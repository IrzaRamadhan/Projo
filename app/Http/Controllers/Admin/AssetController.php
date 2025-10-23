<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssetRequest;
use App\Services\AssetFileService;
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
use App\Notifications\ActionVerificationRequested;

class AssetController extends Controller
{
    public function __construct(
        private AssetFileService $fileService
    ) {
    }
    /**
     * Display a listing of assets with pagination and search functionality
     */
    public function index(Request $request)
    {
        $query = Asset::with([
            'subKategori',
            'lokasi',
            'penanggungJawab',
            'dinas',
            'vendor'
        ]);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_bmd', 'like', "%{$search}%")
                ->orWhere('nomor_seri', 'like', "%{$search}%")
                ->orWhere('nama_aset', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%")
                ->orWhere('kondisi', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%")
                ->orWhereHas('subKategori', function ($subQ) use ($search) {
                    $subQ->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('lokasi', function ($lokQ) use ($search) {
                    $lokQ->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('penanggungJawab', function ($userQ) use ($search) {
                    $userQ->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->get('kategori'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter by kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->get('kondisi'));
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        // Define allowed sort fields to prevent SQL injection
        $allowedSortFields = [
            'kode_bmd',
            'nomor_seri', 
            'nama_aset',
            'nilai_perolehan',
            'tanggal_perolehan',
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
    public function create(): View|RedirectResponse
    {
        try {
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
            $validated['tanggal_pemeliharaan'] = now()->addMonths($validated['periode_pemeliharaan']);
            $validated['status_verifikasi'] = 'menunggu_verifikasi'; // Set menunggu verifikasi
            $asset = Asset::create($validated);
            Log::info('Asset created', ['id' => $asset->id]);

            // Kirim notifikasi ke verifikator dinas
            $this->sendAssetVerificationNotification($asset);

            DB::commit();
            Log::info('Transaction committed');

            return redirect()->route('assets.index')
                ->with('success', 'Asset berhasil dibuat. Menunggu verifikasi dari Verifikator Dinas.');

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
    public function show(string $id): View|RedirectResponse
    {
        try {
            $asset = Asset::with([
                'subKategori',
                'lokasi', 
                'penanggungJawab',
                'dinas',
                'vendor'
            ])->findOrFail($id);

            return view('admin.assets.show', compact('asset'));

        } catch (Exception $e) {
            Log::error('Error loading asset details: ' . $e->getMessage(), ['asset_id' => $id]);

            return redirect()->route('assets.index')
                ->with('error', 'Asset tidak ditemukan atau terjadi kesalahan.');
        }
    }

    /**
     * Show the form for editing the specified asset
     */
    public function edit(string $id): View|RedirectResponse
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
            
            return redirect()->route('assets.index')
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

            $asset->update($validated);

            DB::commit();

        return redirect()->route('assets.index')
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
            
            DB::beginTransaction();
            
            // Soft delete: Change status to 'akan-dihapus' instead of deleting
            $asset->status = 'akan-dihapus';
            $asset->save();

            DB::commit();

            return redirect()->route('assets.index')
                ->with('success', 'Asset berhasil ditandai untuk dihapus. Status diubah menjadi "Akan Dihapus".');

        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Error soft deleting asset: ' . $e->getMessage(), [
                'asset_id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('assets.index')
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
     * Approve (Setujui) asset
     */
    public function approve($id): RedirectResponse
    {
        try {
            $asset = Asset::findOrFail($id);
            
            DB::beginTransaction();

            $asset->status_verifikasi = 'disetujui';
            $asset->verifikator_id = Auth::id();
            $asset->tanggal_verifikasi = now();
            $asset->save();

            DB::commit();

            // Kirim notifikasi ke OPD Dinas
            event(new ActionVerified($asset, 'disetujui'));

            return redirect()->back()
                ->with('success', 'Asset berhasil disetujui.');
                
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
     * Reject (Tolak) asset
     */
    public function reject(Request $request, $id): RedirectResponse
    {
        try {
            $request->validate([
                'catatan_verifikasi' => 'required|string|max:1000',
            ]);

            $asset = Asset::findOrFail($id);
            
            DB::beginTransaction();

            $asset->status_verifikasi = 'ditolak';
            $asset->verifikator_id = Auth::id();
            $asset->tanggal_verifikasi = now();
            $asset->catatan_verifikasi = $request->catatan_verifikasi;
            $asset->save();

            DB::commit();

            // Kirim notifikasi ke OPD Dinas
            event(new ActionVerified($asset, 'ditolak'));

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
        // Cari user dengan role Verifikator dari dinas yang sama
        $verifikators = User::where('dinas_id', $asset->dinas_id)
            ->whereHas('role', function($query) {
                $query->where('name', 'verifikator');
            })->get();

        if ($verifikators->count() > 0) {
            Notification::send($verifikators, new ActionVerificationRequested($asset, 'asset_baru'));
        }
    }
}
