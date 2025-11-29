<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sdm;
use App\Models\Dinas;
use App\Models\Asset;
use App\Models\User;
use App\Exports\SdmExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Exception;

class SdmController extends Controller
{
    /**
     * Display a listing of SDM with pagination and search functionality
     */
    public function index(Request $request)
    {
        $query = Sdm::with(['dinas', 'assetParent']);

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Filter berdasarkan role
        if ($userRole === 'opd' && $user->dinas_id) {
            // OPD hanya bisa lihat SDM dari dinas mereka sendiri
            // $query->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
        }
        // Auditor dan Diskominfo bisa lihat SEMUA SDM dari SEMUA dinas tanpa filter

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_sdm', 'like', "%{$search}%")
                ->orWhere('nip', 'like', "%{$search}%")
                ->orWhere('jabatan', 'like', "%{$search}%")
                ->orWhere('unit_kerja', 'like', "%{$search}%")
                ->orWhere('status_kepegawaian', 'like', "%{$search}%")
                ->orWhereHas('dinas', function ($dinasQ) use ($search) {
                    $dinasQ->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by status_kepegawaian
        if ($request->filled('status_kepegawaian')) {
            $query->where('status_kepegawaian', $request->get('status_kepegawaian'));
        }

        // Filter by status_sdm
        if ($request->filled('status_sdm')) {
            $query->where('status_sdm', $request->get('status_sdm'));
        }

        // Filter by tingkat_risiko_sdm
        if ($request->filled('tingkat_risiko_sdm')) {
            $query->where('tingkat_risiko_sdm', $request->get('tingkat_risiko_sdm'));
        }

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        // Define allowed sort fields to prevent SQL injection
        $allowedSortFields = [
            'nama_sdm',
            'nip',
            'jabatan',
            'tanggal_bergabung',
            'created_at'
        ];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Get per page value from request or use default 15
        $perPage = $request->get('per_page', 15);
        $perPage = in_array($perPage, [10, 15, 25, 50, 100]) ? $perPage : 15;

        $sdmList = $query->paginate($perPage);

        // If the request is AJAX, return only the table partial
        if ($request->ajax()) {
            return view('admin.sdm.partials.table', compact('sdmList'));
        }

        return view('admin.sdm.index', compact('sdmList'));
    }

    /**
     * Show the form for creating a new SDM
     */
    public function create(): View|RedirectResponse
    {
        try {
            $dinas = Dinas::orderBy('name')->get();
            $assets = Asset::orderBy('nama_aset')->get();

            // Get risk settings for form (same as AssetBarang)
            $kategoriRisiko = \App\Models\KategoriRisiko::where('is_active', true)->get();
            $areaDampak = \App\Models\AreaDampakRisiko::where('is_active', true)->get();
            $levelDampak = \App\Models\LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();

            return view('admin.sdm.create', compact('dinas', 'assets', 'kategoriRisiko', 'areaDampak', 'levelDampak'));
        } catch (Exception $e) {
            Log::error('Error loading SDM create form: ' . $e->getMessage());
            return redirect()->route('sdm.index')
                ->with('error', 'Terjadi kesalahan saat memuat form. Silakan coba lagi.');
        }
    }

    /**
     * Store a newly created SDM in storage
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_sdm' => 'required|string|max:100',
            'nip' => 'nullable|string|max:30|unique:sdm,nip',
            'jabatan' => 'required|string|max:100',
            'unit_kerja' => 'required|string|max:100',
            // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
            'status_kepegawaian' => 'required|in:ASN,Non-ASN,Kontrak,Magang',
            'tingkat_pendidikan' => 'required|string|max:50',
            'kompetensi' => 'nullable|string',
            'sertifikasi' => 'nullable|string',
            'pengalaman_kerja' => 'required|integer|min:0',
            'peran_sistem' => 'required|string|max:50',
            'tingkat_risiko_sdm' => 'required|in:Low,Medium,High',
            'status_sdm' => 'required|in:Aktif,Tidak Aktif,Mutasi,Pensiun',
            'tanggal_bergabung' => 'required|date',
            'asset_parent_id' => 'nullable|exists:assets,id',
        ]);

        try {
            DB::beginTransaction();

            $validated['created_by'] = Auth::id();
            $validated['updated_by'] = Auth::id();

            $sdm = Sdm::create($validated);

            DB::commit();

            return redirect()->route('sdm.index')
                ->with('success', 'SDM berhasil dibuat.');

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Error creating SDM: ' . $e->getMessage(), [
                'exception_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat SDM: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified SDM
     */
    public function show(string $id): View|RedirectResponse
    {
        try {
            $sdm = Sdm::with(['dinas', 'assetParent', 'creator', 'updater'])->findOrFail($id);

            return view('admin.sdm.show', compact('sdm'));

        } catch (Exception $e) {
            Log::error('Error loading SDM details: ' . $e->getMessage(), ['sdm_id' => $id]);

            return redirect()->route('sdm.index')
                ->with('error', 'SDM tidak ditemukan atau terjadi kesalahan.');
        }
    }

    /**
     * Show the form for editing the specified SDM
     */
    public function edit(string $id): View|RedirectResponse
    {
        try {
            $sdm = Sdm::findOrFail($id);
            $dinas = Dinas::orderBy('name')->get();
            $assets = Asset::orderBy('nama_aset')->get();

            return view('admin.sdm.edit', compact('sdm', 'dinas', 'assets'));

        } catch (Exception $e) {
            Log::error('Error loading SDM edit form: ' . $e->getMessage(), ['sdm_id' => $id]);

            return redirect()->route('sdm.index')
                ->with('error', 'SDM tidak ditemukan atau terjadi kesalahan.');
        }
    }

    /**
     * Update the specified SDM in storage
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'nama_sdm' => 'required|string|max:100',
            'nip' => 'nullable|string|max:30|unique:sdm,nip,' . $id . ',sdm_id',
            'jabatan' => 'required|string|max:100',
            'unit_kerja' => 'required|string|max:100',
            // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
            'status_kepegawaian' => 'required|in:ASN,Non-ASN,Kontrak,Magang',
            'tingkat_pendidikan' => 'required|string|max:50',
            'kompetensi' => 'nullable|string',
            'sertifikasi' => 'nullable|string',
            'pengalaman_kerja' => 'required|integer|min:0',
            'peran_sistem' => 'required|string|max:50',
            'tingkat_risiko_sdm' => 'required|in:Low,Medium,High',
            'status_sdm' => 'required|in:Aktif,Tidak Aktif,Mutasi,Pensiun',
            'tanggal_bergabung' => 'required|date',
            'asset_parent_id' => 'nullable|exists:assets,id',
        ]);

        try {
            DB::beginTransaction();

            $sdm = Sdm::findOrFail($id);

            $validated['updated_by'] = Auth::id();

            $sdm->update($validated);

            DB::commit();

            return redirect()->route('sdm.index')
                ->with('success', 'SDM berhasil diupdate.');

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Error updating SDM: ' . $e->getMessage(), [
                'sdm_id' => $id,
                'exception_class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengupdate SDM: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified SDM from storage
     */
    public function destroy(string $id): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $sdm = Sdm::findOrFail($id);
            $sdm->delete();

            DB::commit();

            return redirect()->route('sdm.index')
                ->with('success', 'SDM berhasil dihapus.');

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Error deleting SDM: ' . $e->getMessage(), ['sdm_id' => $id]);

            return redirect()->route('sdm.index')
                ->with('error', 'Terjadi kesalahan saat menghapus SDM.');
        }
    }

    /**
     * Export SDM data to Excel
     */
    public function export(Request $request)
    {
        $fileName = 'sdm-' . date('Y-m-d-His') . '.xlsx';
        return Excel::download(new SdmExport($request), $fileName);
    }
}
