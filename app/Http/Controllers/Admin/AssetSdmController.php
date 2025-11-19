<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetSdm;
use App\Models\AssetSdmSertifikat;
use App\Models\Dinas;
use App\Models\Kompetensi;
use App\Models\Lokasi;
use App\Models\UnitKerja;
use App\Models\User;
use App\Exports\AssetSdmExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Exception;

class AssetSdmController extends Controller
{
    /**
     * Display a listing of SDM assets
     */
    public function index(Request $request)
    {
        $query = Asset::with([
            'lokasi',
            'dinas',
            'assetSdm.unitKerja'
        ])->whereHas('assetSdm'); // Only assets that have assetSdm relationship

        $user = Auth::user();
        $userRole = $user->role->name ?? null;

        // Role-based filtering
        // Diskominfo & Auditor: can see all assets from any dinas
        // Admin OPD, OPD Dinas, Verifikator: can only see assets from their dinas
        if (in_array($userRole, ['admin dinas', 'opd', 'verifikator']) && $user->dinas_id) {
            $query->where('dinas_id', $user->dinas_id);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_bmd', 'like', "%{$search}%")
                ->orWhere('nama_asset', 'like', "%{$search}%")
                ->orWhereHas('lokasi', function ($lokQ) use ($search) {
                    $lokQ->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('dinas', function ($dinQ) use ($search) {
                    $dinQ->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('assetSdm', function ($sdmQ) use ($search) {
                    $sdmQ->where('nip', 'like', "%{$search}%")
                        ->orWhere('jabatan', 'like', "%{$search}%");
                });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        // Define allowed sort fields with their actual column names
        $allowedSorts = [
            'kode_bmd' => 'kode_bmd',
            'nama_asset' => 'nama_asset',
            'nip' => 'nip',
            'status' => 'status',
            'created_at' => 'created_at'
        ];
        
        // Validate sort field
        if (array_key_exists($sortField, $allowedSorts)) {
            $actualSortField = $allowedSorts[$sortField];
            
            // Handle related table sorting
            if ($sortField === 'nip') {
                $query->leftJoin('asset_sdms', 'assets.id', '=', 'asset_sdms.asset_id')
                      ->orderBy('asset_sdms.nip', $sortOrder)
                      ->select('assets.*');
            } else {
                $query->orderBy($actualSortField, $sortOrder);
            }
        } else {
            $query->latest();
        }

        $assets = $query->paginate(10)->appends($request->except('page'));

        return view('admin.asset-sdm.index', compact('assets'));
    }

    /**
     * Show the form for creating a new SDM asset
     */
    public function create()
    {
        $user = Auth::user();
        $userRole = $user->role->name ?? null;
        $userDinasId = $user->dinas_id;

        // Get dinas based on role
        if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
            $dinas = Dinas::where('id', $user->dinas_id)->get();
        } else {
            $dinas = Dinas::all();
        }

        $lokasi = Lokasi::all();
        $unitKerjas = UnitKerja::with('dinas')->get();
        
        // Get penanggung jawab options based on role
        if ($userRole === 'diskominfo') {
            // Diskominfo can select any user as penanggung jawab
            $penanggungJawabOptions = User::with('dinas')
                ->whereHas('role', function($q) {
                    $q->whereIn('name', ['admin dinas', 'opd', 'verifikator']);
                })
                ->orderBy('name')
                ->get();
        } else {
            // Other OPD can only select users from their own dinas
            $penanggungJawabOptions = User::with('dinas')
                ->where('dinas_id', $user->dinas_id)
                ->whereHas('role', function($q) {
                    $q->whereIn('name', ['admin dinas', 'opd', 'verifikator']);
                })
                ->orderBy('name')
                ->get();
        }

        return view('admin.asset-sdm.create', compact(
            'dinas', 
            'lokasi', 
            'unitKerjas', 
            'penanggungJawabOptions',
            'userRole',
            'userDinasId'
        ));
    }

    /**
     * Store a newly created SDM asset in storage (PENGAJUAN)
     * Status will be set to 'pending' - waiting for Verifikator approval
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'dinas_id' => 'required|exists:dinas,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'penanggung_jawab_id' => 'required|exists:users,id',
            'nama_asset' => 'required|string|max:255',
            'kode_bmd' => 'nullable|string|max:255|unique:assets,kode_bmd',
            'nomor_seri' => 'nullable|string|max:255',
            'kategori' => 'required|in:ti,non-ti',
            'periode_pemeliharaan' => 'nullable|in:3,6,12',
            
            // AssetSdm specific fields
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            'nip' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();
            
            // Create Asset with PENDING status (SPRINT-2 Business Flow)
            $asset = Asset::create([
                'dinas_id' => $request->dinas_id,
                'lokasi_id' => $request->lokasi_id,
                'penanggung_jawab_id' => $request->penanggung_jawab_id,
                'nama_asset' => $request->nama_asset,
                'kode_bmd' => $request->kode_bmd,
                'nomor_seri' => $request->nomor_seri,
                'kategori' => $request->kategori,
                'periode_pemeliharaan' => $request->periode_pemeliharaan ?? 12,
                'status' => 'pending', // SPRINT-2: Always start as pending
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            // Create AssetSdm
            AssetSdm::create([
                'asset_id' => $asset->id,
                'unit_kerja_id' => $request->unit_kerja_id,
                'nip' => $request->nip,
                'jabatan' => $request->jabatan,
                'catatan' => $request->catatan,
            ]);

            DB::commit();

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Pengajuan Asset SDM berhasil dibuat. Menunggu persetujuan dari Verifikator Dinas.');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error creating asset SDM: ' . $e->getMessage());
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan asset SDM: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified SDM asset
     */
    public function show(Asset $assetSdm)
    {
        $assetSdm->load([
            'lokasi',
            'dinas',
            'assetSdm.unitKerja',
            'assetSdm.sertifikats.kompetensi',
            'assetSdm'
        ]);

        // Load all kompetensis for dropdown
        $kompetensis = Kompetensi::orderBy('nama')->get();

        return view('admin.asset-sdm.show', compact('assetSdm', 'kompetensis'));
    }

    /**
     * Show the form for editing the specified SDM asset
     */
    public function edit(Asset $assetSdm)
    {
        $assetSdm->load('assetSdm');

        $user = Auth::user();
        $userRole = $user->role->name ?? null;
        $userDinasId = $user->dinas_id;

        // Get dinas based on role
        if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
            $dinas = Dinas::where('id', $user->dinas_id)->get();
        } else {
            $dinas = Dinas::all();
        }

        $lokasi = Lokasi::all();
        $unitKerjas = UnitKerja::with('dinas')->get();
        
        // Get penanggung jawab options based on role
        if ($userRole === 'diskominfo') {
            // Diskominfo can select any user as penanggung jawab
            $penanggungJawabOptions = \App\Models\User::with('dinas')
                ->whereHas('role', function($q) {
                    $q->whereIn('name', ['admin dinas', 'opd', 'verifikator']);
                })
                ->orderBy('name')
                ->get();
        } else {
            // Other OPD can only select users from their own dinas
            $penanggungJawabOptions = \App\Models\User::with('dinas')
                ->where('dinas_id', $user->dinas_id)
                ->whereHas('role', function($q) {
                    $q->whereIn('name', ['admin dinas', 'opd', 'verifikator']);
                })
                ->orderBy('name')
                ->get();
        }

        return view('admin.asset-sdm.edit', compact(
            'assetSdm', 
            'dinas', 
            'lokasi', 
            'unitKerjas', 
            'penanggungJawabOptions',
            'userRole',
            'userDinasId'
        ));
    }

    /**
     * Update the specified SDM asset in storage (PEMELIHARAAN)
     * Note: Status changes should use specific business flow methods (approve, reject, etc.)
     */
    public function update(Request $request, Asset $assetSdm): RedirectResponse
    {
        // Handle status-only update (for maintenance mode toggle)
        if ($request->has('status_only') && $request->status_only == '1') {
            $request->validate([
                'status' => 'required|in:aktif,pemeliharaan',
            ]);

            try {
                $assetSdm->update([
                    'status' => $request->status,
                    'updated_by' => Auth::id(),
                ]);

                $message = $request->status === 'pemeliharaan' 
                    ? 'Mode pemeliharaan diaktifkan. Silakan upload sertifikat kompetensi.'
                    : 'Pemeliharaan selesai. Status kembali ke Aktif.';

                return redirect()
                    ->back()
                    ->with('success', $message);

            } catch (Exception $e) {
                Log::error('Error updating asset SDM status: ' . $e->getMessage());
                
                return redirect()
                    ->back()
                    ->with('error', 'Gagal mengubah status: ' . $e->getMessage());
            }
        }

        // Regular update with validation
        $request->validate([
            'dinas_id' => 'required|exists:dinas,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'penanggung_jawab_id' => 'required|exists:users,id',
            'nama_asset' => 'required|string|max:255',
            'kode_bmd' => 'nullable|string|max:255|unique:assets,kode_bmd,' . $assetSdm->id,
            'nomor_seri' => 'nullable|string|max:255',
            'kategori' => 'required|in:ti,non-ti',
            'periode_pemeliharaan' => 'nullable|in:3,6,12',
            
            // AssetSdm specific fields
            'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            'nip' => 'nullable|string|max:255',
            'jabatan' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            // Update Asset (without changing status)
            $assetSdm->update([
                'dinas_id' => $request->dinas_id,
                'lokasi_id' => $request->lokasi_id,
                'penanggung_jawab_id' => $request->penanggung_jawab_id,
                'nama_asset' => $request->nama_asset,
                'kode_bmd' => $request->kode_bmd,
                'nomor_seri' => $request->nomor_seri,
                'kategori' => $request->kategori,
                'periode_pemeliharaan' => $request->periode_pemeliharaan ?? 12,
                'updated_by' => $user->id,
            ]);

            // Update AssetSdm
            $assetSdm->assetSdm->update([
                'unit_kerja_id' => $request->unit_kerja_id,
                'nip' => $request->nip,
                'jabatan' => $request->jabatan,
                'catatan' => $request->catatan,
            ]);

            DB::commit();

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Asset SDM berhasil diperbarui');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error updating asset SDM: ' . $e->getMessage());
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui asset SDM: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified SDM asset from storage (Hard Delete - Diskominfo only)
     */
    public function destroy(Asset $assetSdm): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Delete will cascade to asset_sdms table
            $assetSdm->delete();

            DB::commit();

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Asset SDM berhasil dihapus');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error deleting asset SDM: ' . $e->getMessage());
            
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus asset SDM: ' . $e->getMessage());
        }
    }

    // ==================================================================================
    // SPRINT-2 BUSINESS FLOW METHODS
    // ==================================================================================

    /**
     * APPROVE PENGAJUAN ASSET (Verifikator Dinas)
     * Change status from 'pending' to 'aktif'
     */
    public function approve(Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            // Verify status is pending
            if ($assetSdm->status !== 'pending') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pending yang dapat disetujui');
            }

            // Verify user is verifikator for this dinas
            $userRole = $user->role->name ?? null;
            if ($userRole === 'verifikator' && $user->dinas_id !== $assetSdm->dinas_id) {
                return redirect()
                    ->back()
                    ->with('error', 'Anda hanya dapat menyetujui asset dari dinas Anda');
            }

            $assetSdm->update([
                'status' => 'aktif',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Pengajuan asset berhasil disetujui');

        } catch (Exception $e) {
            Log::error('Error approving asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menyetujui asset: ' . $e->getMessage());
        }
    }

    /**
     * REJECT PENGAJUAN ASSET (Verifikator Dinas)
     * Change status from 'pending' to 'ditolak'
     */
    public function reject(Request $request, Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            // Verify status is pending
            if ($assetSdm->status !== 'pending') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pending yang dapat ditolak');
            }

            // Verify user is verifikator for this dinas
            $userRole = $user->role->name ?? null;
            if ($userRole === 'verifikator' && $user->dinas_id !== $assetSdm->dinas_id) {
                return redirect()
                    ->back()
                    ->with('error', 'Anda hanya dapat menolak asset dari dinas Anda');
            }

            $assetSdm->update([
                'status' => 'ditolak',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Pengajuan asset ditolak');

        } catch (Exception $e) {
            Log::error('Error rejecting asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menolak asset: ' . $e->getMessage());
        }
    }

    /**
     * START MAINTENANCE (Pemeliharaan)
     * Change status from 'aktif' to 'pemeliharaan'
     */
    public function startMaintenance(Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            // Verify status is aktif
            if ($assetSdm->status !== 'aktif') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status aktif yang dapat dipelihara');
            }

            $assetSdm->update([
                'status' => 'pemeliharaan',
                'tanggal_pemeliharaan' => now(),
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Asset berhasil masuk status pemeliharaan');

        } catch (Exception $e) {
            Log::error('Error starting maintenance for asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal memulai pemeliharaan: ' . $e->getMessage());
        }
    }

    /**
     * COMPLETE MAINTENANCE (Selesai Pemeliharaan)
     * Change status from 'pemeliharaan' to 'aktif'
     */
    public function completeMaintenance(Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            // Verify status is pemeliharaan
            if ($assetSdm->status !== 'pemeliharaan') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pemeliharaan yang dapat diselesaikan');
            }

            $assetSdm->update([
                'status' => 'aktif',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->back()
                ->with('success', 'Pemeliharaan asset berhasil diselesaikan');

        } catch (Exception $e) {
            Log::error('Error completing maintenance for asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menyelesaikan pemeliharaan: ' . $e->getMessage());
        }
    }

    /**
     * PROPOSE DECOMMISSION (Pengajuan Decommission)
     * Change status from 'aktif' to 'non_aktif' (simplified - or you can use a separate 'pending_decommission' status)
     */
    public function proposeDecommission(Request $request, Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            // Verify status is aktif
            if ($assetSdm->status !== 'aktif') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status aktif yang dapat diajukan decommission');
            }

            // For now, we directly set to non_aktif
            // In production, you might want to add a 'pending_decommission' status
            $assetSdm->update([
                'status' => 'non_aktif',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Pengajuan decommission berhasil. Status asset diubah menjadi non-aktif.');

        } catch (Exception $e) {
            Log::error('Error proposing decommission for asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal mengajukan decommission: ' . $e->getMessage());
        }
    }

    /**
     * APPROVE DECOMMISSION (Verifikator/Diskominfo)
     * Already handled by proposeDecommission for now
     */
    public function approveDecommission(Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            $assetSdm->update([
                'status' => 'non_aktif',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Decommission asset disetujui');

        } catch (Exception $e) {
            Log::error('Error approving decommission for asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menyetujui decommission: ' . $e->getMessage());
        }
    }

    /**
     * REJECT DECOMMISSION (Verifikator/Diskominfo)
     */
    public function rejectDecommission(Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            $assetSdm->update([
                'status' => 'aktif',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Pengajuan decommission ditolak. Asset kembali aktif.');

        } catch (Exception $e) {
            Log::error('Error rejecting decommission for asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menolak decommission: ' . $e->getMessage());
        }
    }

    /**
     * PROPOSE DISPOSAL (Pengajuan Penghapusan)
     * Change status from 'non_aktif' to 'dihapus'
     */
    public function proposeDisposal(Request $request, Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            // Verify status is non_aktif
            if ($assetSdm->status !== 'non_aktif') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status non-aktif yang dapat diajukan disposal');
            }

            $assetSdm->update([
                'status' => 'dihapus',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Pengajuan disposal berhasil. Asset akan dihapus setelah disetujui.');

        } catch (Exception $e) {
            Log::error('Error proposing disposal for asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal mengajukan disposal: ' . $e->getMessage());
        }
    }

    /**
     * APPROVE DISPOSAL (Verifikator/Diskominfo)
     */
    public function approveDisposal(Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            $assetSdm->update([
                'status' => 'dihapus',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Disposal asset disetujui. Asset telah dihapus dari inventaris.');

        } catch (Exception $e) {
            Log::error('Error approving disposal for asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menyetujui disposal: ' . $e->getMessage());
        }
    }

    /**
     * REJECT DISPOSAL (Verifikator/Diskominfo)
     */
    public function rejectDisposal(Asset $assetSdm): RedirectResponse
    {
        try {
            $user = Auth::user();
            
            $assetSdm->update([
                'status' => 'non_aktif',
                'updated_by' => $user->id,
            ]);

            return redirect()
                ->route('asset-sdm.index')
                ->with('success', 'Pengajuan disposal ditolak. Asset tetap non-aktif.');

        } catch (Exception $e) {
            Log::error('Error rejecting disposal for asset SDM: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menolak disposal: ' . $e->getMessage());
        }
    }

    /**
     * EXPORT ASSET SDM
     */
    public function export(Request $request)
    {
        $fileName = 'asset-sdm-' . date('Y-m-d-His') . '.xlsx';
        return Excel::download(new AssetSdmExport($request), $fileName);
    }

    /**
     * Upload sertifikat untuk asset SDM
     */
    public function uploadSertifikat(Request $request, Asset $assetSdm): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kompetensi_id' => 'required|exists:kompetensis,id',
            'lampiran' => 'required|file|max:2048|mimes:pdf,doc,docx,jpg,jpeg,png',
        ], [
            'lampiran.max' => 'Ukuran file maksimal 2 MB',
            'lampiran.mimes' => 'File harus berformat PDF, DOC, DOCX, JPG, JPEG, atau PNG',
        ]);

        try {
            DB::beginTransaction();

            // Upload file
            $file = $request->file('lampiran');
            $path = $file->store('sertifikat-sdm', 'public');

            // Simpan data sertifikat
            AssetSdmSertifikat::create([
                'asset_sdm_id' => $assetSdm->assetSdm->id,
                'kompetensi_id' => $validated['kompetensi_id'],
                'nama' => $validated['nama'],
                'lampiran' => $path,
            ]);

            // Update tanggal maintenance
            $assetSdm->assetSdm->update([
                'last_maintenance_date' => now(),
                'next_maintenance_date' => now()->addYear(),
            ]);

            DB::commit();

            return redirect()->route('asset-sdm.show', $assetSdm->id)
                ->with('success', 'Sertifikat berhasil diupload.');

        } catch (Exception $e) {
            DB::rollBack();

            // Hapus file jika ada error
            if (isset($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            Log::error('Error uploading sertifikat: ' . $e->getMessage(), [
                'asset_sdm_id' => $assetSdm->id,
                'request_data' => $request->all(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengupload sertifikat: ' . $e->getMessage());
        }
    }

    /**
     * Delete sertifikat
     */
    public function deleteSertifikat(Asset $assetSdm, AssetSdmSertifikat $sertifikat): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Pastikan sertifikat milik asset SDM ini
            if ($sertifikat->asset_sdm_id !== $assetSdm->assetSdm->id) {
                return redirect()->back()->with('error', 'Sertifikat tidak ditemukan.');
            }

            $sertifikat->delete();

            DB::commit();

            return redirect()->route('asset-sdm.show', $assetSdm->id)
                ->with('success', 'Sertifikat berhasil dihapus.');

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Error deleting sertifikat: ' . $e->getMessage(), [
                'asset_sdm_id' => $assetSdm->id,
                'sertifikat_id' => $sertifikat->id,
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus sertifikat.');
        }
    }

    /**
     * Download sertifikat file
     */
    public function downloadSertifikat(Asset $assetSdm, AssetSdmSertifikat $sertifikat)
    {
        try {
            // Pastikan sertifikat milik asset SDM ini
            if ($sertifikat->asset_sdm_id !== $assetSdm->assetSdm->id) {
                return redirect()->back()->with('error', 'Sertifikat tidak ditemukan.');
            }

            if (!$sertifikat->lampiran || !Storage::disk('public')->exists($sertifikat->lampiran)) {
                return redirect()->back()->with('error', 'File tidak ditemukan.');
            }

            $filePath = Storage::disk('public')->path($sertifikat->lampiran);
            return response()->download($filePath, $sertifikat->nama);

        } catch (Exception $e) {
            Log::error('Error downloading sertifikat: ' . $e->getMessage(), [
                'asset_sdm_id' => $assetSdm->id,
                'sertifikat_id' => $sertifikat->id,
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat mendownload file.');
        }
    }
}
