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
use App\Models\AssetRisk;
use App\Models\Jabatan;
use Carbon\Carbon;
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
            // 'lokasi',
            'unitKerja.dinas',
            'assetSdm',
            'assetSdm.jabatan'

        ])->whereHas('assetSdm'); // Only assets that have assetSdm relationship

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Role-based filtering
        // Diskominfo & Auditor: can see all assets from any dinas
        // Admin OPD, OPD Dinas, Verifikator: can only see assets from their dinas
        if (in_array($userRole, ['admin dinas', 'opd', 'verifikator']) && $user->dinas_id) {
            // $query->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_bmd', 'like', "%{$search}%")
                    ->orWhere('nama_asset', 'like', "%{$search}%")
                    // ->orWhereHas('lokasi', function ($lokQ) use ($search) {
                    //     $lokQ->where('nama', 'like', "%{$search}%");
                    // })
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
        $userRole = $user->role->nama ?? null;
        $userDinasId = $user->dinas_id;

        // Get dinas based on role
        if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
            $dinas = Dinas::where('id', $user->dinas_id)->get();
        } else {
            $dinas = Dinas::all();
        }

        $unitKerjas = UnitKerja::with('dinas')->get();
        $jabatans = Jabatan::orderBy('nama')->get();

        // Get risk management settings
        $kategoriRisiko = \App\Models\KategoriRisiko::where('is_active', true)->get();
        $areaDampak = \App\Models\AreaDampakRisiko::where('is_active', true)->get();
        $levelDampak = \App\Models\LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
        $levelKemungkinan = \App\Models\LevelKemungkinanRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();

        // Get kompetensi for certificates
        $kompetensis = \App\Models\Kompetensi::orderBy('nama')->get();

        return view('admin.asset-sdm.create', compact(
            'dinas',
            'unitKerjas',
            'userRole',
            'userDinasId',
            'jabatans',
            'kategoriRisiko',
            'areaDampak',
            'levelDampak',
            'levelKemungkinan',
            'kompetensis'
        ));
    }

    /**
     * Store a newly created SDM asset in storage (PENGAJUAN)
     * Status will be set to 'pending' - waiting for Verifikator approval
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'nama_asset' => 'required|string|max:255',
            'kategori' => 'required|in:ti,non-ti',
            'periode_pemeliharaan' => 'nullable|in:3,6,12',

            // AssetSdm specific fields
            'nip' => 'nullable|string|max:255',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'catatan' => 'nullable|string',

            // Certificates validation
            'certificates' => 'nullable|array',
            'certificates.*.kompetensi_id' => 'required_with:certificates.*|exists:kompetensi,id',
            'certificates.*.nama' => 'required_with:certificates.*|string|max:255',
            'certificates.*.lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',

            // Risk assessments validation
            'risk_assessments' => 'nullable|array',
            'risk_assessments.*.kategori_risiko_id' => 'nullable|exists:kategori_risiko,id',
            'risk_assessments.*.kejadian' => 'nullable|string',
            'risk_assessments.*.penyebab' => 'nullable|string',
            'risk_assessments.*.area_dampak_id' => 'nullable|exists:area_dampak_risiko,id',
            'risk_assessments.*.level_dampak_id' => 'nullable|exists:level_dampak_risiko,id',
            'risk_assessments.*.level_kemungkinan_id' => 'nullable|exists:level_kemungkinan_risiko,id',
            'risk_assessments.*.besaran' => 'required|numeric|min:0',
            'risk_assessments.*.klasifikasi' => 'required|string|in:Sangat Rendah,Rendah,Sedang,Tinggi,Sangat Tinggi',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            // Create Asset with PENDING status (SPRINT-2 Business Flow)
            // $calculatedTanggalPemeliharaan = null;
            // if ($request->filled('periode_pemeliharaan') && is_numeric($request->periode_pemeliharaan)) {
            //     try {
            //         $months = (int) $request->periode_pemeliharaan;
            //         if ($months > 0) {
            //             $calculatedTanggalPemeliharaan = Carbon::now()->addMonths($months)->toDateTimeString();
            //         }
            //     } catch (\Exception $e) {
            //         // fallback to null on any error
            //         $calculatedTanggalPemeliharaan = null;
            //     }
            // }
            $calculatedTanggalPemeliharaan = Carbon::now()->addMonths(12)->toDateTimeString();
            $asset = Asset::create([
                'unit_kerja_id' => $request->unit_kerja_id,
                'nama_asset' => $request->nama_asset,
                'kategori' => $request->kategori,
                'periode_pemeliharaan' => $request->periode_pemeliharaan ?? 12,
                'tanggal_pemeliharaan' => $calculatedTanggalPemeliharaan,

                'status' => 'pending', // SPRINT-2: Always start as pending
                // 'created_by' => $user->id, // TODO: Field removed from migration
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            // Create AssetSdm
            $assetSdm = AssetSdm::create([
                'asset_id' => $asset->id,
                'unit_kerja_id' => $request->unit_kerja_id,
                'nip' => $request->nip,
                'jabatan_id' => $request->jabatan_id,
                'catatan' => $request->catatan,
            ]);

            // Save certificates if provided
            if ($request->has('certificates') && is_array($request->certificates)) {
                foreach ($request->certificates as $index => $certData) {
                    $lampiranPath = null;

                    // Handle file upload
                    if ($request->hasFile("certificates.{$index}.lampiran")) {
                        $file = $request->file("certificates.{$index}.lampiran");
                        $lampiranPath = $file->store('certificates', 'public');
                    }

                    \App\Models\AssetSdmSertifikat::create([
                        'asset_sdm_id' => $assetSdm->id,
                        'kompetensi_id' => $certData['kompetensi_id'],
                        'nama' => $certData['nama'],
                        'lampiran' => $lampiranPath,
                    ]);
                }
            }

            // Save risk assessments if provided
            // dd($request->risk_assessments);

            if ($request->has('risk_assessments') && is_array($request->risk_assessments)) {
                foreach ($request->risk_assessments as $riskData) {
                    AssetRisk::create([
                        'asset_id' => $asset->id,
                        'jenis' => $riskData['jenis'],
                        'kejadian' => $riskData['kejadian'],
                        'penyebab' => $riskData['penyebab'],
                        'kategori_risiko_id' => $riskData['kategori_risiko_id'],
                        'area_dampak_id' => $riskData['area_dampak_id'],
                        'level_dampak_id' => $riskData['level_dampak_id'],
                        'level_kemungkinan_id' => $riskData['level_kemungkinan_id'],
                        'nilai_resiko' => $riskData['besaran'],
                        'label_klasifikasi' => $riskData['klasifikasi'],
                        'created_by' => $user->id,
                    ]);
                }
            }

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
            // 'lokasi',
            'unitKerja.dinas',
            'assetSdm.sertifikat.kompetensi',
            'assetSdm',
            'assetSdm.jabatan',
            'risikoPenilaians.kategoriRisiko',
            'risikoPenilaians.areaDampak',
            'risikoPenilaians.levelDampak',
            'risikoPenilaians.levelKemungkinan'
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
        $assetSdm->load(['assetSdm.sertifikat', 'unitKerja.dinas', 'risikoPenilaians']);

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;
        $userDinasId = $user->dinas_id;

        // Get dinas based on role
        if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
            $dinas = Dinas::where('id', $user->dinas_id)->get();
        } else {
            $dinas = Dinas::all();
        }

        $unitKerjas = UnitKerja::with('dinas')->get();
        $jabatans = Jabatan::orderBy('nama')->get();

        // Get risk management settings
        $kategoriRisiko = \App\Models\KategoriRisiko::where('is_active', true)->get();
        $areaDampak = \App\Models\AreaDampakRisiko::where('is_active', true)->get();
        $levelDampak = \App\Models\LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
        $levelKemungkinan = \App\Models\LevelKemungkinanRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();

        // Get kompetensi for certificates
        $kompetensis = \App\Models\Kompetensi::orderBy('nama')->get();

        return view('admin.asset-sdm.edit', compact(
            'assetSdm',
            'dinas',
            'unitKerjas',
            'userRole',
            'userDinasId',
            'jabatans',
            'kategoriRisiko',
            'areaDampak',
            'levelDampak',
            'levelKemungkinan',
            'kompetensis'
        ));
    }

    /**
     * Update the specified SDM asset in storage (PEMELIHARAAN)
     * Note: Status changes should use specific business flow methods (approve, reject, etc.)
     */
    public function update(Request $request, Asset $assetSdm): RedirectResponse
    {
        // Debug: Log request data
        Log::info('Update Asset SDM Request:', [
            'certificates' => $request->certificates,
            'risk_assessments' => $request->risk_assessments,
        ]);

        // Handle status-only update (for maintenance mode toggle)
        if ($request->has('status_only') && $request->status_only == '1') {
            $request->validate([
                'status' => 'required|in:aktif,pemeliharaan',
            ]);

            try {
                $assetSdm->update([
                    'status' => $request->status,
                    // 'updated_by' => Auth::id(), // TODO: Field removed from migration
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
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'nama_asset' => 'required|string|max:255',
            'kategori' => 'required|in:ti,non-ti',
            'periode_pemeliharaan' => 'nullable|in:3,6,12',

            // AssetSdm specific fields
            'nip' => 'nullable|string|max:255',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'catatan' => 'nullable|string',

            // Certificates validation
            'certificates' => 'nullable|array',
            'certificates.*.kompetensi_id' => 'required_with:certificates.*|exists:kompetensi,id',
            'certificates.*.nama' => 'required_with:certificates.*|string|max:255',
            'certificates.*.lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',

            // Risk assessments validation
            'risk_assessments' => 'nullable|array',
            'risk_assessments.*.kategori_risiko_id' => 'nullable|exists:kategori_risiko,id',
            'risk_assessments.*.kejadian' => 'nullable|string',
            'risk_assessments.*.penyebab' => 'nullable|string',
            'risk_assessments.*.area_dampak_id' => 'nullable|exists:area_dampak_risiko,id',
            'risk_assessments.*.level_dampak_id' => 'nullable|exists:level_dampak_risiko,id',
            'risk_assessments.*.level_kemungkinan_id' => 'nullable|exists:level_kemungkinan_risiko,id',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            // Update Asset (without changing status)
            $assetSdm->update([
                'unit_kerja_id' => $request->unit_kerja_id,
                'nama_asset' => $request->nama_asset,
                'kategori' => $request->kategori,
                'periode_pemeliharaan' => $request->periode_pemeliharaan ?? 12,
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            // Update AssetSdm
            $assetSdm->assetSdm->update([
                'unit_kerja_id' => $request->unit_kerja_id,
                'nip' => $request->nip,
                'jabatan_id' => $request->jabatan_id,
                'catatan' => $request->catatan,
            ]);

            // Update certificates if provided
            if ($request->has('certificates') && is_array($request->certificates)) {
                // Delete existing certificates
                $assetSdm->assetSdm->sertifikat()->delete();

                // Add new certificates
                foreach ($request->certificates as $index => $certData) {
                    $lampiranPath = null;

                    // Handle file upload
                    if ($request->hasFile("certificates.{$index}.lampiran")) {
                        $file = $request->file("certificates.{$index}.lampiran");
                        $lampiranPath = $file->store('certificates', 'public');
                    }

                    \App\Models\AssetSdmSertifikat::create([
                        'asset_sdm_id' => $assetSdm->assetSdm->id,
                        'kompetensi_id' => $certData['kompetensi_id'],
                        'nama' => $certData['nama'],
                        'lampiran' => $lampiranPath,
                    ]);
                }
            }

            // Update risk assessments if provided
            if ($request->has('risk_assessments') && is_array($request->risk_assessments)) {
                // Delete existing risks for this asset
                \App\Models\RisikoPenilaian::where('asset_id', $assetSdm->id)
                    ->where('jenis', 'asset_sdm')
                    ->delete();

                // Add new risks
                foreach ($request->risk_assessments as $riskData) {
                    \App\Models\RisikoPenilaian::create([
                        'asset_id' => $assetSdm->id,
                        'jenis' => 'asset_sdm',
                        'kategori_risiko_id' => $riskData['kategori_risiko_id'],
                        'kejadian' => $riskData['kejadian'],
                        'penyebab' => $riskData['penyebab'],
                        'area_dampak_id' => $riskData['area_dampak_id'],
                        'level_dampak_id' => $riskData['level_dampak_id'],
                        'level_kemungkinan_id' => $riskData['level_kemungkinan_id'],
                    ]);
                }
            }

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
            $userRole = $user->role->nama ?? null;
            if ($userRole === 'verifikator' && $user->dinas_id !== $assetSdm->dinas_id) {
                return redirect()
                    ->back()
                    ->with('error', 'Anda hanya dapat menyetujui asset dari dinas Anda');
            }

            $assetSdm->update([
                'status' => 'aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
            $userRole = $user->role->nama ?? null;
            if ($userRole === 'verifikator' && $user->dinas_id !== $assetSdm->dinas_id) {
                return redirect()
                    ->back()
                    ->with('error', 'Anda hanya dapat menolak asset dari dinas Anda');
            }

            $assetSdm->update([
                'status' => 'ditolak',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
                // 'updated_by' => $user->id, // TODO: Field removed from migration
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
     * NOTE: Deletion is prevented for SDM assets as per requirement #9
     */
    public function deleteSertifikat(Asset $assetSdm, AssetSdmSertifikat $sertifikat): RedirectResponse
    {
        // REQUIREMENT #9: Prevent deletion of maintenance records for SDM assets
        return redirect()->back()
            ->with('error', 'Penghapusan sertifikat kompetensi (riwayat pemeliharaan) untuk Asset SDM tidak diperbolehkan.');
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
