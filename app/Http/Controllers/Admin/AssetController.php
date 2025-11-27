<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssetRequest;
use App\Http\Requests\MaintenanceRequest;
use App\Services\AssetFileService;
use App\Services\MaintenanceService;
use App\Models\Asset;
use App\Models\Dinas;
use App\Models\SubKategori;
use App\Models\Lokasi;
use App\Models\UnitKerja;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Exception;
use App\Events\ActionVerified;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AssetVerificationRequested;
use App\Notifications\AssetVerificationResult;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AssetsExport;

class AssetController extends Controller
{
    public function __construct(
        private AssetFileService $fileService,
        private MaintenanceService $maintenanceService
    ) {
    }
    /**
     * Display a listing of assets with pagination and search functionality
     */
    public function index(Request $request)
    {
        $query = Asset::with([
            'lokasi',
            'dinas',
            'assetBarang.penanggungJawab',
            'assetBarang.vendor',
            'assetBarang.subKategori',
            'assetSdm.unitKerja'
        ]);

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // SPRINT-2 Role-based filtering
        // Diskominfo: Full access all dinas
        // Admin Dinas: Full access own dinas only
        // OPD Dinas: Own dinas only
        // Verifikator: All dinas (for approval purposes)
        // Auditor, Teknisi, Bidang, Seksi: Read-only all dinas
        
        if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
            // Admin Dinas and OPD: scoped to their dinas only
            // $query->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
        }
        // Diskominfo, Verifikator, Auditor, Teknisi, Bidang, Seksi: can view all assets from all dinas

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_bmd', 'like', "%{$search}%")
                ->orWhere('nomor_seri', 'like', "%{$search}%")
                ->orWhere('nama_asset', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%")
                ->orWhereHas('lokasi', function ($lokQ) use ($search) {
                    $lokQ->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('dinas', function ($dinQ) use ($search) {
                    $dinQ->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('assetBarang', function ($barangQ) use ($search) {
                    $barangQ->where('kondisi', 'like', "%{$search}%")
                        ->orWhereHas('penanggungJawab', function ($userQ) use ($search) {
                            $userQ->where('name', 'like', "%{$search}%");
                        });
                })
                ->orWhereHas('assetSdm', function ($sdmQ) use ($search) {
                    $sdmQ->where('nip', 'like', "%{$search}%")
                        ->orWhere('jabatan', 'like', "%{$search}%");
                });
            });
        }

        // Filter by kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->get('kategori'));
        }

        // Filter by jenis_asset (barang or sdm)
        if ($request->filled('jenis_asset')) {
            $query->where('jenis_asset', $request->get('jenis_asset'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter by kondisi (via asset_barangs)
        if ($request->filled('kondisi')) {
            $query->whereHas('assetBarang', function ($q) use ($request) {
                $q->where('kondisi', $request->get('kondisi'));
            });
        }

        // Filter by status_verifikasi
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->get('status_verifikasi'));
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        // Define allowed sort fields to prevent SQL injection
        $allowedSortFields = [
            'kode_bmd',
            'nomor_seri', 
            'nama_asset',
            'created_at'
        ];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $assets = $query->paginate(15);

        // If the request is AJAX, return only the table partial
        if ($request->ajax()) {
            return view('admin.assets.partials.table', compact('assets'));
        }

        return view('admin.assets.index', compact('assets'));
    }

    /**
     * Show the form for creating a new asset
     */
    public function create()
    {
        try {
            $subKategoris = SubKategori::orderBy('nama')->get();
            $lokasis = Lokasi::orderBy('nama')->get();
            $dinas = Dinas::orderBy('nama')->get();
            $vendors = Vendor::orderBy('nama')->get();
            
            // Get users (exclude diskominfo and auditor from penanggung jawab options)
            $users = User::with(['role', 'dinas'])
                ->whereHas('role', function($query) {
                    $query->whereNotIn('name', ['diskominfo', 'auditor']);
                })
                ->orderBy('name')
                ->get();

            return view('admin.assets.create', compact('subKategoris', 'lokasis', 'dinas', 'vendors', 'users'));
        } catch (Exception $e) {
            Log::error('Error loading asset create form: ' . $e->getMessage());
            return redirect()->route('assets.index')
                ->with('error', 'Terjadi kesalahan saat memuat form. Silakan coba lagi.');
        }
    }

    /**
     * Store a newly created asset in storage
     */
    public function store(AssetRequest $request): RedirectResponse
    {
        Log::info('AssetController::store called', [
            'has_file' => $request->hasFile('lampiran_file'),
            'user_id' => Auth::id()
        ]);

        $validated = $request->validated();
        
        Log::info('Validation passed', ['validated_keys' => array_keys($validated)]);

        try {
            DB::beginTransaction();
            
            Log::info('Transaction started');

            // Handle file upload
            if ($request->hasFile('lampiran_file')) {
                Log::info('Uploading file...');
                $validated['lampiran_file'] = $this->fileService->uploadFile($request->file('lampiran_file'));
                Log::info('File uploaded', ['path' => $validated['lampiran_file']]);
            }

            Log::info('Creating asset...', ['data' => $validated]);
            
            // SPRINT-2: Enforce dinas_id for admin dinas and opd
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
                // Admin Dinas and OPD can only create assets for their own dinas
                $validated['dinas_id'] = $user->dinas_id;
            } elseif ($userRole === 'diskominfo') {
                // Diskominfo can create for any dinas (use form input)
                // $validated['dinas_id'] already set from form
            }
            
            // Calculate next maintenance date if periode_pemeliharaan is set
            if (isset($validated['periode_pemeliharaan'])) {
                $validated['tanggal_pemeliharaan'] = now()->addMonths((int)$validated['periode_pemeliharaan']);
            }
            
            $validated['created_by'] = Auth::id();
            $validated['updated_by'] = Auth::id();
            
            // SPRINT-2: All assets start with "pending" status and require approval
            // Status workflow: pending → (approved) → aktif → pemeliharaan → non_aktif → dihapus
            $validated['status'] = 'pending';
            
            $asset = Asset::create($validated);
            Log::info('Asset created', ['id' => $asset->id, 'status' => 'pending']);

            // Send notification to verifikator/admin for approval
            $this->sendAssetVerificationNotification($asset);

            DB::commit();
            Log::info('Transaction committed');

            return redirect()->route('assets.index')
                ->with('success', 'Asset berhasil dibuat. Menunggu persetujuan dari Verifikator/Admin.');

        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Transaction rolled back');
            
            // Delete uploaded file if exists
            if (isset($validated['lampiran_file'])) {
                $this->fileService->deleteFile($validated['lampiran_file']);
            }
            
            Log::error('Error creating asset: ' . $e->getMessage(), [
                'exception_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['lampiran_file']),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat asset: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified asset
     */
    public function show(Request $request, string $id): View|RedirectResponse
    {
        try {
            $asset = Asset::with([
                'lokasi', 
                'dinas',
                'assetBarang.penanggungJawab',
                'assetBarang.vendor',
                'assetBarang.subKategori',
                'assetSdm.unitKerja'
            ])->findOrFail($id);

            return view('admin.assets.show', compact('asset'));

        } catch (Exception $e) {
            Log::error('Error loading asset details: ' . $e->getMessage(), ['asset_id' => $id]);

            // Keep the previous query parameters
            $queryParams = $request->query();
            
            return redirect()->route('assets.index', $queryParams)
                ->with('error', 'Asset tidak ditemukan atau terjadi kesalahan.');
        }
    }

    /**
     * Show the form for editing the specified asset
     */
    public function edit(Request $request, string $id): View|RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            $subKategoris = SubKategori::orderBy('nama')->get();
            $lokasis = Lokasi::orderBy('nama')->get();
            $dinas = Dinas::orderBy('name')->get();
            $vendors = Vendor::orderBy('nama')->get();
            
            // Get users (exclude diskominfo and auditor from penanggung jawab options)
            $users = User::with(['role', 'dinas'])
                ->whereHas('role', function($query) {
                    $query->whereNotIn('name', ['diskominfo', 'auditor']);
                })
                ->orderBy('name')
                ->get();

            return view('admin.assets.edit', compact('asset', 'subKategoris', 'lokasis', 'dinas', 'vendors', 'users'));

        } catch (Exception $e) {
            Log::error('Error loading asset edit form: ' . $e->getMessage(), ['asset_id' => $id]);
            
            // Keep the previous query parameters
            $queryParams = $request->query();
            
            return redirect()->route('assets.index', $queryParams)
                ->with('error', 'Asset tidak ditemukan atau terjadi kesalahan saat memuat form edit.');
        }
    }

    /**
     * Update the specified asset in storage
     */
    public function update(AssetRequest $request, string $id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // SPRINT-2: Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            // Admin Dinas and OPD can only update assets from their dinas
            if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->route('assets.index', ['jenis_asset' => $asset->jenis_asset])
                        ->with('error', 'Anda tidak memiliki akses untuk mengupdate asset ini.');
                }
            }

            $validated = $request->validated();

            DB::beginTransaction();

            $oldFile = $asset->lampiran_file;

            // Handle file removal
            if ($request->filled('remove_file') && $request->get('remove_file')) {
                $this->fileService->deleteFile($oldFile);
                $validated['lampiran_file'] = null;
            }
            // Handle new file upload
            elseif ($request->hasFile('lampiran_file')) {
                $validated['lampiran_file'] = $this->fileService->replaceFile($oldFile, $request->file('lampiran_file'));
            }

            // Remove the remove_file flag from validated data
            unset($validated['remove_file']);
            
            // SPRINT-2: Admin Dinas and OPD cannot change dinas_id
            if (in_array($userRole, ['admin dinas', 'opd'])) {
                unset($validated['dinas_id']); // Prevent dinas_id change
            }

            $validated['updated_by'] = Auth::id();

            $asset->update($validated);

            DB::commit();

        return redirect()->route('assets.index', ['jenis_asset' => $asset->jenis_asset])
                ->with('success', 'Asset berhasil diupdate.');

        } catch (Exception $e) {
            DB::rollBack();
            
            // Delete newly uploaded file if exists and there was an error
            if (isset($validated['lampiran_file']) && $validated['lampiran_file'] && 
                $validated['lampiran_file'] !== $asset->lampiran_file) {
                $this->fileService->deleteFile($validated['lampiran_file']);
            }
            
            Log::error('Error updating asset: ' . $e->getMessage(), [
                'asset_id' => $id,
                'request_data' => $request->except(['lampiran_file']),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengupdate asset. Silakan coba lagi.');
        }
    }

    /**
     * Soft delete - Change status to 'akan-dihapus' instead of permanent deletion
     */
    public function destroy(string $id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // SPRINT-2: Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            // Admin Dinas and OPD can only delete assets from their dinas
            if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->route('assets.index', ['jenis_asset' => $asset->jenis_asset])
                        ->with('error', 'Anda tidak memiliki akses untuk menghapus asset ini.');
                }
            }
            
            DB::beginTransaction();
            
            // Soft delete: Change status to 'akan-dihapus' instead of deleting
            $asset->status = 'akan-dihapus';
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();

            DB::commit();

            return redirect()->route('assets.index', ['jenis_asset' => $asset->jenis_asset])
                ->with('success', 'Asset berhasil ditandai untuk dihapus. Status diubah menjadi "Akan Dihapus".');

        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Error soft deleting asset: ' . $e->getMessage(), [
                'asset_id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('assets.index', ['jenis_asset' => $asset->jenis_asset])
                ->with('error', 'Terjadi kesalahan saat menghapus asset. Silakan coba lagi.');
        }
    }

    /**
     * Permanently delete asset from database (hard delete)
     * This should be used with caution, only for admin purposes
     */
    public function forceDelete(string $id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            $fileName = $asset->lampiran_file;
            
            DB::beginTransaction();
            
            // Permanently delete the asset
            $asset->delete();
            
            // Then delete file if exists
            if ($fileName) {
                $this->fileService->deleteFile($fileName);
            }

            DB::commit();

            return redirect()->route('assets.index')
                ->with('success', 'Asset berhasil dihapus permanen dari database.');

        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Error permanently deleting asset: ' . $e->getMessage(), [
                'asset_id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('assets.index')
                ->with('error', 'Terjadi kesalahan saat menghapus asset permanen. Silakan coba lagi.');
        }
    }

    /**
     * Approve (Setujui) asset pengajuan - SPRINT-2
     * Can be done by: Diskominfo, Admin Dinas, Verifikator
     */
    public function approve($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // SPRINT-2: Authorization - check dinas scope for admin dinas
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if ($userRole === 'admin dinas' && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk menyetujui asset ini.');
                }
            }
            
            // Check if asset is in pending status
            if ($asset->status !== 'pending') {
                return redirect()->back()
                    ->with('error', 'Hanya asset dengan status "pending" yang dapat disetujui.');
            }
            
            DB::beginTransaction();

            // SPRINT-2: Change status from pending to aktif
            $asset->status = 'aktif';
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();

            // Kirim notifikasi ke user yang membuat asset (created_by)
            if ($asset->creator) {
                $asset->creator->notify(new AssetVerificationResult($asset, 'disetujui'));
            }

            // Trigger event
            event(new ActionVerified($asset, 'asset', 'approved'));

            DB::commit();

            return redirect()->back()
                ->with('success', 'Asset berhasil disetujui dan status diubah menjadi aktif.');
                
        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Error approving asset: ' . $e->getMessage(), [
                'asset_id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyetujui asset. Silakan coba lagi.');
        }
    }

    /**
     * Reject (Tolak) asset pengajuan - SPRINT-2
     * Can be done by: Diskominfo, Admin Dinas, Verifikator
     */
    public function reject(Request $request, $id): RedirectResponse
    {
        try {
            $request->validate([
                'catatan_verifikasi' => 'nullable|string|max:1000',
            ]);

            $asset = Asset::findOrFail($id);
            
            // SPRINT-2: Authorization - check dinas scope for admin dinas
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if ($userRole === 'admin dinas' && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk menolak asset ini.');
                }
            }
            
            // Check if asset is in pending status
            if ($asset->status !== 'pending') {
                return redirect()->back()
                    ->with('error', 'Hanya asset dengan status "pending" yang dapat ditolak.');
            }
            
            DB::beginTransaction();

            // SPRINT-2: Change status to ditolak
            $asset->status = 'ditolak';
            $asset->catatan_verifikasi = $request->catatan_verifikasi;
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();

            // Kirim notifikasi ke user yang membuat asset (created_by)
            if ($asset->creator) {
                $asset->creator->notify(new AssetVerificationResult($asset, 'ditolak'));
            }

            // Trigger event
            event(new ActionVerified($asset, 'asset', 'rejected'));

            DB::commit();

            return redirect()->back()
                ->with('success', 'Asset telah ditolak.');
                
        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Error rejecting asset: ' . $e->getMessage(), [
                'asset_id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menolak asset. Silakan coba lagi.');
        }
    }

    /**
     * Kirim notifikasi verifikasi ke Verifikator Dinas
     */
    private function sendAssetVerificationNotification(Asset $asset)
    {
        // Find verifikators from same unit kerja
        $verifikators = User::where('unit_kerja_id', $asset->unit_kerja_id)
            ->whereHas('role', function($query) {
                $query->where('nama', 'verifikator');
            })->get();

        if ($verifikators->count() > 0) {
            // Kirim notifikasi ke semua verifikator di unit kerja tersebut
            Notification::send($verifikators, new AssetVerificationRequested($asset, 'asset_baru'));
            
            Log::info('Asset verification notification sent', [
                'asset_id' => $asset->id,
                'unit_kerja_id' => $asset->unit_kerja_id,
                'verifikator_count' => $verifikators->count(),
                'status_verifikasi' => $asset->status_verifikasi
            ]);
        } else {
            Log::warning('No verifikator found for asset', [
                'asset_id' => $asset->id,
                'dinas_id' => $asset->dinas_id,
            ]);
        }
    }

    /**
     * Export assets to Excel
     */
    public function export(Request $request)
    {
        $fileName = 'assets_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new AssetsExport($request), $fileName);
    }

    // ============================================
    // SPRINT-2: Additional Workflow Methods
    // ============================================

    /**
     * Start Maintenance for an asset
     * Allowed: Diskominfo, Admin Dinas, OPD (NOT Verifikator)
     * 
     * SPRINT-2: Enhanced dengan parent-child logic
     * - Ketika parent maintenance, semua children juga maintenance
     * - Status tidak berubah sebelum submit form (masih pemeliharaan)
     */
    public function startMaintenance($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk asset ini.');
                }
            }
            
            // Use MaintenanceService
            $this->maintenanceService->startMaintenance($asset, $user, [], false);
            
            $message = 'Asset berhasil masuk status pemeliharaan.';
            if ($asset->hasChildren()) {
                $childCount = $asset->children()->count();
                $message .= " {$childCount} child asset juga ikut maintenance.";
            }
            
            return redirect()->back()->with('success', $message);
                
        } catch (Exception $e) {
            Log::error('Error starting maintenance: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Complete Maintenance for an asset
     * Allowed: Diskominfo, Admin Dinas, OPD
     * 
     * SPRINT-2: Enhanced dengan form lengkap
     * - Form berisi: seluruh data asset dapat diupdate + field pemeliharaan
     * - Harga pemeliharaan, keterangan, bukti (file)
     * - Tanggal pemeliharaan berubah berdasarkan submit form
     * - Next schedule dihitung dari periode
     */
    public function completeMaintenance(MaintenanceRequest $request, $id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk asset ini.');
                }
            }
            
            // Validate data from request
            $data = $request->validated();
            
            // Handle file upload jika ada
            if ($request->hasFile('bukti_pemeliharaan')) {
                $data['bukti_pemeliharaan'] = $request->file('bukti_pemeliharaan');
            }
            
            // Use MaintenanceService
            $this->maintenanceService->completeMaintenance($asset, $user, $data);
            
            $message = 'Pemeliharaan asset selesai. Status kembali ke aktif.';
            if ($asset->hasChildren()) {
                $childCount = $asset->children()->count();
                $message .= " {$childCount} child asset juga kembali aktif.";
            }
            
            if ($asset->tanggal_pemeliharaan) {
                $nextDate = $asset->tanggal_pemeliharaan->format('d F Y');
                $message .= " Next maintenance: {$nextDate}.";
            }
            
            return redirect()->back()->with('success', $message);
                
        } catch (Exception $e) {
            Log::error('Error completing maintenance: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Propose Decommission for an asset
     * Allowed: Diskominfo, Admin Dinas, OPD
     */
    public function proposeDecommission($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk asset ini.');
                }
            }
            
            // Can only propose decommission if aktif or pemeliharaan
            if (!in_array($asset->status, ['aktif', 'pemeliharaan'])) {
                return redirect()->back()
                    ->with('error', 'Hanya asset dengan status "aktif" atau "pemeliharaan" yang dapat diusulkan decommission.');
            }
            
            DB::beginTransaction();
            
            $asset->status = 'non_aktif'; // Waiting for approval
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();
            
            // TODO: Send notification to verifikator/admin for approval
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Usulan decommission asset berhasil diajukan. Menunggu persetujuan.');
                
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error proposing decommission: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengajukan decommission.');
        }
    }

    /**
     * Approve Decommission
     * Allowed: Diskominfo, Admin Dinas, Verifikator
     */
    public function approveDecommission($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if ($userRole === 'admin dinas' && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk menyetujui asset ini.');
                }
            }
            
            if ($asset->status !== 'non_aktif') {
                return redirect()->back()
                    ->with('error', 'Hanya asset dengan status "non_aktif" yang dapat disetujui decommission-nya.');
            }
            
            DB::beginTransaction();
            
            // Status remains non_aktif after decommission approval
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Decommission asset berhasil disetujui.');
                
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error approving decommission: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyetujui decommission.');
        }
    }

    /**
     * Reject Decommission (return to aktif)
     * Allowed: Diskominfo, Admin Dinas, Verifikator
     */
    public function rejectDecommission($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if ($userRole === 'admin dinas' && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk menolak asset ini.');
                }
            }
            
            if ($asset->status !== 'non_aktif') {
                return redirect()->back()
                    ->with('error', 'Hanya asset dengan status "non_aktif" yang dapat ditolak decommission-nya.');
            }
            
            DB::beginTransaction();
            
            // Return to aktif status
            $asset->status = 'aktif';
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Decommission asset ditolak. Status kembali ke aktif.');
                
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error rejecting decommission: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menolak decommission.');
        }
    }

    /**
     * Propose Disposal for an asset
     * Allowed: Diskominfo, Admin Dinas, OPD
     */
    public function proposeDisposal($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if (in_array($userRole, ['admin dinas', 'opd']) && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk asset ini.');
                }
            }
            
            // Can only propose disposal if non_aktif
            if ($asset->status !== 'non_aktif') {
                return redirect()->back()
                    ->with('error', 'Hanya asset dengan status "non_aktif" yang dapat diusulkan disposal.');
            }
            
            DB::beginTransaction();
            
            // Keep non_aktif, waiting for disposal approval
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();
            
            // TODO: Send notification to verifikator/admin for disposal approval
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Usulan disposal asset berhasil diajukan. Menunggu persetujuan.');
                
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error proposing disposal: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengajukan disposal.');
        }
    }

    /**
     * Approve Disposal (mark as dihapus)
     * Allowed: Diskominfo, Admin Dinas, Verifikator
     */
    public function approveDisposal($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if ($userRole === 'admin dinas' && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk menyetujui asset ini.');
                }
            }
            
            if ($asset->status !== 'non_aktif') {
                return redirect()->back()
                    ->with('error', 'Hanya asset dengan status "non_aktif" yang dapat disetujui disposal-nya.');
            }
            
            DB::beginTransaction();
            
            $asset->status = 'dihapus';
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Disposal asset berhasil disetujui. Status diubah menjadi "dihapus".');
                
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error approving disposal: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyetujui disposal.');
        }
    }

    /**
     * Reject Disposal (return to non_aktif)
     * Allowed: Diskominfo, Admin Dinas, Verifikator
     */
    public function rejectDisposal($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            // Authorization check
            $user = Auth::user();
            $userRole = $user->role->nama ?? null;
            
            if ($userRole === 'admin dinas' && $user->dinas_id) {
                if ($asset->dinas_id !== $user->dinas_id) {
                    return redirect()->back()
                        ->with('error', 'Anda tidak memiliki akses untuk menolak asset ini.');
                }
            }
            
            DB::beginTransaction();
            
            // Keep as non_aktif
            // $asset->updated_by = Auth::id(); // TODO: Field removed from migration
            $asset->save();
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Disposal asset ditolak. Status tetap "non_aktif".');
                
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error rejecting disposal: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menolak disposal.');
        }
    }
}
