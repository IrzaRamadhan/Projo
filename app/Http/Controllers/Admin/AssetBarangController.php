<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetBarang;
use App\Models\AssetRisk;
use App\Models\KategoriRisiko;
use App\Models\AreaDampakRisiko;
use App\Models\AssetMaintenanceLog;
use App\Models\Dinas;
use App\Models\Lokasi;
use App\Models\SubKategori;
use App\Models\Vendor;
use App\Models\User;
use App\Exports\AssetBarangExport;
use App\Models\LevelDampakRisiko;
use App\Services\RiskCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Exception;

class AssetBarangController extends Controller
{
    /**
     * Display verification queue for verifikator
     */
    public function verificationQueue()
    {
        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Only verifikator can access this page
        if ($userRole !== 'verifikator') {
            return redirect()->route('asset-barang.index')
                ->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }

        // Get pending approvals (new asset requests)
        $pendingApprovals = Asset::with([
            'unitKerja.dinas',
            'assetBarang.vendor',
            'assetBarang.subKategori'
        ])
            ->whereHas('assetBarang')
            ->where('status', 'pending');

        // Get pending decommissions
        $pendingDecommissions = Asset::with([
            'unitKerja.dinas',
            'assetBarang.vendor',
            'assetBarang.subKategori'
        ])
            ->whereHas('assetBarang')
            ->where('status', 'pending_decommission');

        // Get pending disposals
        $pendingDisposals = Asset::with([
            'unitKerja.dinas',
            'assetBarang.vendor',
            'assetBarang.subKategori'
        ])
            ->whereHas('assetBarang')
            ->where('status', 'pending_disposal');

        // Filter by dinas for verifikator
        if ($user->unitKerja->dinas_id) {
            // unit_kerja table contains the dinas_id; filter assets by their unitKerja's dinas_id
            $pendingApprovals->whereHas('unitKerja', function ($q) use ($user) {
                $q->where('dinas_id', $user->unitKerja->dinas_id);
            });
            $pendingDecommissions->whereHas('unitKerja', function ($q) use ($user) {
                $q->where('dinas_id', $user->unitKerja->dinas_id);
            });
            $pendingDisposals->whereHas('unitKerja', function ($q) use ($user) {
                $q->where('dinas_id', $user->unitKerja->dinas_id);
            });
        }

        $pendingApprovals = $pendingApprovals->get();
        $pendingDecommissions = $pendingDecommissions->get();
        $pendingDisposals = $pendingDisposals->get();

        // dd($user->unitKerja->dinas_id, $pendingApprovals);

        return view('admin.asset-barang.verification-queue', compact(
            'pendingApprovals',
            'pendingDecommissions',
            'pendingDisposals'
        ));
    }

    /**
     * Display a listing of Barang assets
     */
    public function index(Request $request)
    {
        $query = Asset::with([
            // 'lokasi',
            'unitKerja.dinas',
            // 'penanggung_jawab',
            'assetBarang.vendor',
            'assetBarang.subKategori'
        ])->whereHas('assetBarang'); // Only assets that have assetBarang relationship

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Role-based filtering
        // Diskominfo & Auditor: can see all assets from any dinas
        // Admin OPD, OPD Dinas, Verifikator: can only see assets from their dinas
        if (!in_array($userRole, ['diskominfo', 'auditor']) && $user->unitKerja->dinas_id) {
            // Filter by unit_kerja that belongs to user's dinas
            $query->whereHas('unitKerja', function ($q) use ($user) {
                $q->where('dinas_id', $user->unitKerja->dinas_id);
            });
        }
        // dd($query->toSql());
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('kode_bmd', 'like', "%{$search}%")
                    ->orWhere('nomor_seri', 'like', "%{$search}%")
                    ->orWhere('nama_asset', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhereHas('lokasi', function ($lokQ) use ($search) {
                        $lokQ->where('nama', 'like', "%{$search}%");
                    })
                    ->orWhereHas('dinas', function ($dinQ) use ($search) {
                        $dinQ->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('penanggung_jawab', function ($userQ) use ($search) {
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

        // Sorting functionality
        $sortField = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');

        // Define allowed sort fields with their actual column names
        $allowedSorts = [
            'kode_bmd' => 'kode_bmd',
            'nama_asset' => 'nama_asset',
            'kategori' => 'kategori',
            'status' => 'status',
            'status_verifikasi' => 'status_verifikasi',
            'nilai_perolehan' => 'nilai_perolehan',
            'created_at' => 'created_at'
        ];

        // Validate sort field
        if (array_key_exists($sortField, $allowedSorts)) {
            $actualSortField = $allowedSorts[$sortField];

            // Handle related table sorting
            if ($sortField === 'nilai_perolehan') {
                $query->leftJoin('asset_barangs', 'assets.id', '=', 'asset_barangs.asset_id')
                    ->orderBy('asset_barangs.nilai_perolehan', $sortOrder)
                    ->select('assets.*');
            } else {
                $query->orderBy($actualSortField, $sortOrder);
            }
        } else {
            $query->latest();
        }

        $assets = $query->paginate(10)->appends($request->except('page'));

        // dd($assets);

        return view('admin.asset-barang.index', compact('assets'));
    }

    /**
     * Show the form for creating a new Barang asset
     */
    public function create()
    {
        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Get dinas and unit_kerja based on role
        if (in_array($userRole, ['admin dinas', 'opd']) && $user->unitKerja->dinas_id) {
            $dinas = Dinas::where('id', $user->unitKerja->dinas_id)->get();
            $unitKerjas = \App\Models\UnitKerja::where('dinas_id', $user->unitKerja->dinas_id)->get();
            // TODO: Field removed from migration
        } else {
            $dinas = Dinas::all();
            $unitKerjas = \App\Models\UnitKerja::all();
        }

        $lokasi = Lokasi::all();
        $subKategoris = SubKategori::all();
        $vendors = Vendor::all();

        // Get users for penanggung jawab (exclude diskominfo and auditor roles)
        $users = User::whereHas('role', function ($query) {
            $query->whereNotIn('name', ['diskominfo', 'auditor']);
        })->get();

        // Get parent assets (only barang type)
        $assetBarangs = Asset::whereHas('assetBarang')->get();

        // Get risk settings for form
        $kategoriRisiko = KategoriRisiko::where('is_active', true)->get();
        $areaDampak = AreaDampakRisiko::where('is_active', true)->get();
        $levelDampak = LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();

        return view('admin.asset-barang.create', compact(
            'dinas',
            'unitKerjas',
            'userRole',
            'lokasi',
            'subKategoris',
            'vendors',
            'users',
            'assetBarangs',
            'kategoriRisiko',
            'areaDampak',
            'levelDampak'
        ));
    }

    /**
     * Store a newly created Barang asset in storage (PENGAJUAN)
     * Status will be set to 'pending' - waiting for Verifikator approval
     */
    public function store(Request $request): RedirectResponse
    {
        // Sanitize formatted currency inputs (e.g. "1.500.000") to plain integers
        if ($request->filled('nilai_perolehan')) {
            $clean = preg_replace('/[^0-9]/', '', $request->input('nilai_perolehan'));
            $request->merge(['nilai_perolehan' => $clean === '' ? null : (int) $clean]);
        }

        $request->validate([
            // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'lokasi_id' => 'required|exists:lokasi,id',
            'nama_asset' => 'required|string|max:255',
            'kode_bmd' => 'nullable|string|max:255|unique:assets,kode_bmd',
            'nomor_seri' => 'nullable|string|max:255',
            'kategori' => 'required|in:ti,non-ti',
            'periode_pemeliharaan' => 'nullable|in:3,6,12',

            // AssetBarang specific fields
            'sub_kategori_id' => 'nullable|exists:sub_kategori,id',
            'penanggung_jawab' => 'nullable', // Can be user ID or manual string
            'penanggung_jawab_manual' => 'nullable|string|max:255',
            'vendor_id' => 'nullable|exists:vendor,id',
            'nilai_perolehan' => 'nullable|integer|min:0',
            'tanggal_perolehan' => 'nullable|date',
            'lampiran_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'lampiran_link' => 'nullable|url',
            'asset_parent_id' => 'nullable|exists:assets,id',
            'keterangan' => 'nullable|string',

            // Risk assessment fields
            'risk_assessments' => 'nullable|array',
            'risk_assessments.*.jenis' => 'required|in:positif,negatif',
            'risk_assessments.*.kejadian' => 'required|string',
            'risk_assessments.*.penyebab' => 'required|string',
            'risk_assessments.*.kategori_risiko_id' => 'required|exists:kategori_risiko,id',
            'risk_assessments.*.area_dampak_id' => 'required|exists:area_dampak_risiko,id',
            'risk_assessments.*.level_dampak_id' => 'required|exists:level_dampak_risiko,id',
            'risk_assessments.*.level_kemungkinan_id' => 'required|exists:level_kemungkinan_risiko,id',
            'risk_assessments.*.besaran' => 'required|numeric|min:0',
            'risk_assessments.*.klasifikasi' => 'required|string|in:Sangat Rendah,Rendah,Sedang,Tinggi,Sangat Tinggi',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            // dd($request->all());
            // Determine penanggung jawab value
            // If penanggung_jawab_manual is filled, use that, otherwise use penanggung_jawab
            $penanggungJawabValue = null;
            if ($request->penanggung_jawab !== "" && $request->penanggung_jawab_manual == "") {
                $dataPenanggungJawab = User::find($request->penanggung_jawab);
                $penanggungJawabValue = $dataPenanggungJawab->name;
            } else {
                $penanggungJawabValue = $request->penanggung_jawab_manual;
            }
            // $penanggungJawabValue = $request->penanggung_jawab_manual ?: $request->penanggung_jawab;

            // Handle file upload
            $lampiranFilePath = null;
            if ($request->hasFile('lampiran_file')) {
                $lampiranFilePath = $request->file('lampiran_file')->store('asset-barang/lampiran', 'public');
            }

            // Create Asset with PENDING status (SPRINT-2 Business Flow)
            // Calculate initial `tanggal_pemeliharaan` based on periode_pemeliharaan (months)
            $calculatedTanggalPemeliharaan = null;
            if ($request->filled('periode_pemeliharaan') && is_numeric($request->periode_pemeliharaan)) {
                try {
                    $months = (int) $request->periode_pemeliharaan;
                    if ($months > 0) {
                        $calculatedTanggalPemeliharaan = Carbon::now()->addMonths($months)->toDateTimeString();
                    }
                } catch (\Exception $e) {
                    // fallback to null on any error
                    $calculatedTanggalPemeliharaan = null;
                }
            }

            $asset = Asset::create([
                'unit_kerja_id' => $request->unit_kerja_id,
                'nama_asset' => $request->nama_asset,
                'kode_bmd' => $request->kode_bmd,
                'nomor_seri' => $request->nomor_seri,
                'kategori' => $request->kategori,
                'periode_pemeliharaan' => $request->periode_pemeliharaan,
                'tanggal_pemeliharaan' => $calculatedTanggalPemeliharaan,
                'status' => 'pending', // SPRINT-2: Always start as pending
                'penanggung_jawab' => $penanggungJawabValue,

                // 'created_by' => $user->id, // TODO: Field removed from migration
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            // Create AssetBarang
            $assetBarangData = [
                'asset_id' => $asset->id,
                'lokasi_id' => $request->lokasi_id,
                'sub_kategori_id' => $request->sub_kategori_id,
                'vendor_id' => $request->vendor_id,
                'nilai_perolehan' => $request->nilai_perolehan,
                'tanggal_perolehan' => $request->tanggal_perolehan,
                'keterangan' => $request->keterangan,
                'lampiran_file' => $lampiranFilePath,
                'lampiran_link' => $request->lampiran_link,
                'asset_parent_id' => $request->asset_parent_id,
                'is_parent' => false,
                'is_child' => $request->asset_parent_id ? true : false,
            ];


            $assetBarang = AssetBarang::create($assetBarangData);

            // Update parent asset's is_parent flag if this is a child
            if ($request->asset_parent_id) {
                $parentAsset = Asset::find($request->asset_parent_id);
                if ($parentAsset && $parentAsset->assetBarang) {
                    $parentAsset->assetBarang->update(['is_parent' => true]);
                }
            }

            // Handle Risk Assessments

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
                ->route('asset-barang.index')
                ->with('success', 'Pengajuan Asset Barang berhasil dibuat. Menunggu persetujuan dari Verifikator Dinas.');
        } catch (Exception $e) {
            DB::rollBack();

            // Delete uploaded file if transaction fails
            if (isset($lampiranFilePath) && Storage::disk('public')->exists($lampiranFilePath)) {
                Storage::disk('public')->delete($lampiranFilePath);
            }

            Log::error('Error creating asset barang: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan asset barang: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified Barang asset
     */
    public function show(Asset $assetBarang)
    {
        $assetBarang->load([
            'assetBarang',
            'assetBarang.lokasi',
            'assetBarang.vendor',
            'assetBarang.subKategori',
            'unitKerja.dinas',
            // 'penanggungJawab',
        ]);

        // dd($assetBarang);

        return view('admin.asset-barang.show', compact('assetBarang'));
    }

    /**
     * Show the form for editing the specified Barang asset
     */
    public function edit(Asset $assetBarang)
    {
        $assetBarang->load('assetBarang');

        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Get dinas and unit_kerja based on role
        if (in_array($userRole, ['admin dinas', 'opd']) && $user->unitKerja->dinas_id) {
            $dinas = Dinas::where('id', $user->unitKerja->dinas_id)->get();
            // $unitKerjas = \App\Models\UnitKerja::where('dinas_id', $user->unitKerja->dinas_id)->get(); // TODO: Field removed from migration
        } else {
            $dinas = Dinas::all();
            $unitKerjas = \App\Models\UnitKerja::all();
        }

        $lokasi = Lokasi::all();
        $subKategoris = SubKategori::all();
        $vendors = Vendor::all();

        // Get users for penanggung jawab (exclude diskominfo and auditor roles)
        $users = User::whereHas('role', function ($query) {
            $query->whereNotIn('name', ['diskominfo', 'auditor']);
        })->get();

        // Get parent assets (only barang type, exclude current)
        $assetBarangs = Asset::whereHas('assetBarang')
            ->where('id', '!=', $assetBarang->id)
            ->get();

        // Get risk settings for form
        $kategoriRisiko = KategoriRisiko::where('is_active', true)->get();
        $areaDampak = AreaDampakRisiko::where('is_active', true)->get();

        // Get existing risk assessments
        // $existingRisks = AssetRisk::where('asset_id', $assetBarang->id)
        //     ->with(['kategori', 'areaDampak', 'creator'])
        //     ->orderByPriority()
        //     ->get();

        return view('admin.asset-barang.edit', compact(
            'assetBarang',
            'dinas',
            'unitKerjas',
            'userRole',
            'lokasi',
            'subKategoris',
            'vendors',
            'users',
            'assetBarangs',
            'kategoriRisiko',
            'areaDampak',
            // 'existingRisks'
        ));
    }

    /**
     * Update the specified Barang asset in storage (PEMELIHARAAN)
     * Note: Status changes should use specific business flow methods (approve, reject, etc.)
     */
    public function update(Request $request, Asset $assetBarang): RedirectResponse
    {

        // dd($request->all());
        // Sanitize formatted currency inputs (e.g. "1.500.000") to plain integers
        if ($request->filled('nilai_perolehan')) {
            $clean = preg_replace('/[^0-9]/', '', $request->input('nilai_perolehan'));
            $request->merge(['nilai_perolehan' => $clean === '' ? null : (int) $clean]);
        }

        $request->validate([
            // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'lokasi_id' => 'required|exists:lokasi,id',
            'nama_asset' => 'required|string|max:255',
            'kode_bmd' => 'nullable|string|max:255|unique:assets,kode_bmd,' . $assetBarang->id,
            'nomor_seri' => 'nullable|string|max:255',
            'kategori' => 'required|in:ti,non-ti',
            'periode_pemeliharaan' => 'nullable|in:3,6,12',

            // AssetBarang specific fields
            'sub_kategori_id' => 'nullable|exists:sub_kategori,id',
            'penanggung_jawab' => 'nullable', // Can be user ID or manual string
            'penanggung_jawab_manual' => 'nullable|string|max:255',
            'vendor_id' => 'nullable|exists:vendor,id',
            'nilai_perolehan' => 'nullable|integer|min:0',
            'lampiran_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'lampiran_link' => 'nullable|url',
            'asset_parent_id' => 'nullable|exists:assets,id',

            // Risk assessment fields
            'risk_assessments' => 'nullable|array',
            'risk_assessments.*.id' => 'nullable|exists:asset_risks,id',
            'risk_assessments.*.jenis' => 'required|in:positif,negatif',
            'risk_assessments.*.kejadian' => 'required|string',
            'risk_assessments.*.penyebab' => 'required|string',
            'risk_assessments.*.kategori_risiko_id' => 'required|exists:kategori_risiko,id',
            'risk_assessments.*.area_dampak_id' => 'required|exists:area_dampak_risiko,id',
            'risk_assessments.*.status_penanganan' => 'nullable|in:belum_ditangani,dalam_proses,selesai',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();

            // Determine penanggung jawab value
            // If penanggung_jawab_manual is filled, use that, otherwise use penanggung_jawab
            $penanggungJawabValue = $request->penanggung_jawab_manual ?: $request->penanggung_jawab;

            // Handle file upload
            $lampiranFilePath = $assetBarang->assetBarang->lampiran_file;
            if ($request->hasFile('lampiran_file')) {
                // Delete old file
                if ($lampiranFilePath && Storage::disk('public')->exists($lampiranFilePath)) {
                    Storage::disk('public')->delete($lampiranFilePath);
                }
                $lampiranFilePath = $request->file('lampiran_file')->store('asset-barang/lampiran', 'public');
            }


            //  $asset = Asset::create([
            //     'unit_kerja_id' => $request->unit_kerja_id,
            //     'nama_asset' => $request->nama_asset,
            //     'kode_bmd' => $request->kode_bmd,
            //     'nomor_seri' => $request->nomor_seri,
            //     'kategori' => $request->kategori,
            //     'periode_pemeliharaan' => $request->periode_pemeliharaan,
            //     'tanggal_pemeliharaan' => $calculatedTanggalPemeliharaan,
            //     'status' => 'pending', // SPRINT-2: Always start as pending
            //     'penanggung_jawab' => $penanggungJawabValue,

            //     // 'created_by' => $user->id, // TODO: Field removed from migration
            //     // 'updated_by' => $user->id, // TODO: Field removed from migration
            // ]);

            // // Create AssetBarang
            // $assetBarangData = [
            //     'asset_id' => $asset->id,
            //     'lokasi_id' => $request->lokasi_id,
            //     'sub_kategori_id' => $request->sub_kategori_id,
            //     'vendor_id' => $request->vendor_id,
            //     'nilai_perolehan' => $request->nilai_perolehan,
            //     'tanggal_perolehan' => $request->tanggal_perolehan,
            //     'keterangan' => $request->keterangan,
            //     'lampiran_file' => $lampiranFilePath,
            //     'lampiran_link' => $request->lampiran_link,
            //     'asset_parent_id' => $request->asset_parent_id,
            //     'is_parent' => false,
            //     'is_child' => $request->asset_parent_id ? true : false,
            // ];
            // Update Asset (without changing status)
            $assetBarang->update([
                'unit_kerja_id' => $request->unit_kerja_id,
                'nama_asset' => $request->nama_asset,
                'kode_bmd' => $request->kode_bmd,
                'nomor_seri' => $request->nomor_seri,
                'kategori' => $request->kategori,
                'periode_pemeliharaan' => $request->periode_pemeliharaan,
                // If periode_pemeliharaan is provided, recalculate tanggal_pemeliharaan from now
                'tanggal_pemeliharaan' => ($request->filled('periode_pemeliharaan') && is_numeric($request->periode_pemeliharaan)) ? Carbon::now()->addMonths((int)$request->periode_pemeliharaan)->toDateTimeString() : $assetBarang->tanggal_pemeliharaan,
                // 'updated_by' => $user->id, // TODO: Field removed from migration
                'penanggung_jawab' => $penanggungJawabValue,

            ]);

            // Update AssetBarang
            $oldParentId = $assetBarang->assetBarang->asset_parent_id;
            $newParentId = $request->asset_parent_id;

            $assetBarang->assetBarang->update([
                'lokasi_id' => $request->lokasi_id,
                'sub_kategori_id' => $request->sub_kategori_id,
                'vendor_id' => $request->vendor_id,
                'nilai_perolehan' =>  $request->nilai_perolehan,
                'tanggal_perolehan' => $request->tanggal_perolehan,
                'keterangan' => $request->keterangan,
                'lampiran_file' => $lampiranFilePath,
                'lampiran_link' => $request->lampiran_link,
                'asset_parent_id' => $newParentId,
                'is_child' => $newParentId ? true : false,
            ]);

            // Update old parent's is_parent flag if changed
            if ($oldParentId && $oldParentId != $newParentId) {
                $oldParent = Asset::find($oldParentId);
                if ($oldParent && $oldParent->assetBarang) {
                    // Check if old parent still has other children
                    $hasOtherChildren = AssetBarang::where('asset_parent_id', $oldParentId)
                        ->where('asset_id', '!=', $assetBarang->id)
                        ->exists();

                    if (!$hasOtherChildren) {
                        $oldParent->assetBarang->update(['is_parent' => false]);
                    }
                }
            }

            // Update new parent's is_parent flag
            if ($newParentId) {
                $newParent = Asset::find($newParentId);
                if ($newParent && $newParent->assetBarang) {
                    $newParent->assetBarang->update(['is_parent' => true]);
                }
            }

            // Handle Risk Assessments
            if ($request->has('risk_assessments') && is_array($request->risk_assessments)) {
                $riskService = new RiskCalculationService();
                $submittedRiskIds = [];

                foreach ($request->risk_assessments as $riskData) {
                    // Calculate besaran risiko and keputusan penanganan
                    $calculation = $riskService->calculateRisk(
                        $riskData['level_kemungkinan'],
                        $riskData['level_dampak'],
                        $riskData['risk_setting_kategori_id']
                    );

                    // Calculate priority
                    $prioritas = $riskService->calculatePriority($calculation['besaran_risiko']);

                    $riskPayload = [
                        'jenis_risiko' => $riskData['jenis_risiko'],
                        'kejadian' => $riskData['kejadian'],
                        'penyebab' => $riskData['penyebab'] ?? null,
                        'dampak' => $riskData['dampak'] ?? null,
                        'risk_setting_kategori_id' => $riskData['risk_setting_kategori_id'],
                        'risk_setting_area_dampak_id' => $riskData['risk_setting_area_dampak_id'] ?? null,
                        'level_kemungkinan' => $riskData['level_kemungkinan'],
                        'level_dampak' => $riskData['level_dampak'],
                        'besaran_risiko' => $calculation['besaran_risiko'],
                        'keputusan_penanganan' => $calculation['keputusan_penanganan'],
                        'prioritas' => $prioritas,
                        'rencana_penanganan' => $riskData['rencana_penanganan'] ?? null,
                        'target_penanganan' => $riskData['target_penanganan'] ?? null,
                        'status_penanganan' => $riskData['status_penanganan'] ?? 'belum_ditangani',
                        // 'updated_by' => $user->id, // TODO: Field removed from migration
                    ];

                    // Update or create risk assessment
                    if (!empty($riskData['id'])) {
                        // Update existing
                        $risk = AssetRisk::where('id', $riskData['id'])
                            ->where('asset_id', $assetBarang->id)
                            ->first();

                        if ($risk) {
                            $risk->update($riskPayload);
                            $submittedRiskIds[] = $risk->id;
                        }
                    } else {
                        // Create new
                        $newRisk = AssetRisk::create(array_merge($riskPayload, [
                            'asset_id' => $assetBarang->id,
                            // 'created_by' => $user->id, // TODO: Field removed from migration
                        ]));
                        $submittedRiskIds[] = $newRisk->id;
                    }
                }

                // Delete risks that were not submitted (removed in form)
                AssetRisk::where('asset_id', $assetBarang->id)
                    ->whereNotIn('id', $submittedRiskIds)
                    ->delete();
            }

            DB::commit();

            return redirect()
                ->route('asset-barang.index')
                ->with('success', 'Asset Barang berhasil diperbarui');
        } catch (Exception $e) {
            DB::rollBack();

            // Delete newly uploaded file if transaction fails
            if ($request->hasFile('lampiran_file') && isset($lampiranFilePath) && Storage::disk('public')->exists($lampiranFilePath)) {
                Storage::disk('public')->delete($lampiranFilePath);
            }

            Log::error('Error updating asset barang: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui asset barang: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified Barang asset from storage
     */
    public function destroy(Asset $assetBarang): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Get parent_id before deletion
            $parentId = $assetBarang->assetBarang ? $assetBarang->assetBarang->asset_parent_id : null;

            // Delete file if exists
            if ($assetBarang->assetBarang && $assetBarang->assetBarang->lampiran_file) {
                $filePath = $assetBarang->assetBarang->lampiran_file;
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            // Delete will cascade to asset_barangs table
            $assetBarang->delete();

            // Update parent's is_parent flag if this was a child
            if ($parentId) {
                $parent = Asset::find($parentId);
                if ($parent && $parent->assetBarang) {
                    // Check if parent still has other children
                    $hasOtherChildren = AssetBarang::where('asset_parent_id', $parentId)->exists();

                    if (!$hasOtherChildren) {
                        $parent->assetBarang->update(['is_parent' => false]);
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('asset-barang.index')
                ->with('success', 'Asset Barang berhasil dihapus');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error deleting asset barang: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus asset barang: ' . $e->getMessage());
        }
    }

    // ==================================================================================
    // SPRINT-2 BUSINESS FLOW METHODS
    // ==================================================================================

    /**
     * APPROVE PENGAJUAN ASSET (Verifikator Dinas)
     * Change status from 'pending' to 'aktif'
     */
    public function approve(Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'pending') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pending yang dapat disetujui');
            }

            $userRole = $user->role->nama ?? null;
            if ($userRole === 'verifikator') {
                $assetDinasId = $assetBarang->unitKerja ? $assetBarang->unitKerja->dinas_id : null;
                if ($user->unitKerja->dinas_id !== $assetDinasId) {
                    return redirect()
                        ->back()
                        ->with('error', 'Anda hanya dapat menyetujui asset dari dinas Anda');
                }
            }

            $assetBarang->update([
                'status' => 'aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->route('asset-barang.index')
                ->with('success', 'Pengajuan asset berhasil disetujui');
        } catch (Exception $e) {
            Log::error('Error approving asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menyetujui asset: ' . $e->getMessage());
        }
    }

    /**
     * REJECT PENGAJUAN ASSET (Verifikator Dinas)
     * Change status from 'pending' to 'ditolak'
     */
    public function reject(Request $request, Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'pending') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pending yang dapat ditolak');
            }

            $userRole = $user->role->nama ?? null;
            if ($userRole === 'verifikator') {
                $assetDinasId = $assetBarang->unitKerja ? $assetBarang->unitKerja->dinas_id : null;
                if ($user->unitKerja->dinas_id !== $assetDinasId) {
                    return redirect()
                        ->back()
                        ->with('error', 'Anda hanya dapat menolak asset dari dinas Anda');
                }
            }

            $assetBarang->update([
                'status' => 'ditolak',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->route('asset-barang.index')
                ->with('success', 'Pengajuan asset ditolak');
        } catch (Exception $e) {
            Log::error('Error rejecting asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menolak asset: ' . $e->getMessage());
        }
    }

    /**
     * START MAINTENANCE (Pemeliharaan)
     */
    public function startMaintenance(Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'aktif') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status aktif yang dapat dipelihara');
            }

            $assetBarang->update([
                'status' => 'pemeliharaan',
                'tanggal_pemeliharaan' => now(),
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->route('asset-barang.index')
                ->with('success', 'Asset berhasil masuk status pemeliharaan');
        } catch (Exception $e) {
            Log::error('Error starting maintenance for asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal memulai pemeliharaan: ' . $e->getMessage());
        }
    }

    /**
     * COMPLETE MAINTENANCE
     * F2.2 Pencatatan riwayat pemeliharaan (jadwal, realisasi, vendor, biaya, catatan teknis)
     */
    public function completeMaintenance(Request $request, Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'pemeliharaan') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pemeliharaan yang dapat diselesaikan');
            }

            // Validasi input
            $validated = $request->validate([
                // Data Asset
                'nama_asset' => 'required|string|max:255',
                'kode_bmd' => 'nullable|string|max:100',
                'nomor_seri' => 'nullable|string|max:100',
                'periode_pemeliharaan' => 'nullable|integer|min:1|max:120',

                // Riwayat Pemeliharaan (F2.2)
                'tanggal_realisasi_pemeliharaan' => 'nullable|date', // Auto-filled dengan hari ini
                'vendor_id' => 'nullable|exists:vendors,id',
                'biaya_pemeliharaan' => 'nullable|numeric|min:0',
                'catatan_teknis_pemeliharaan' => 'required|string',
                'jenis_pemeliharaan' => 'required|in:terjadwal,insidental',
                'bukti_pemeliharaan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            // Auto-set tanggal realisasi ke hari ini jika tidak diisi
            $validated['tanggal_realisasi_pemeliharaan'] = $validated['tanggal_realisasi_pemeliharaan'] ?? now()->format('Y-m-d');

            // Handle file upload
            if ($request->hasFile('bukti_pemeliharaan')) {
                // Delete old file if exists
                if ($assetBarang->bukti_pemeliharaan) {
                    Storage::delete($assetBarang->bukti_pemeliharaan);
                }
                $validated['bukti_pemeliharaan'] = $request->file('bukti_pemeliharaan')
                    ->store('bukti-pemeliharaan', 'public');
            }

            // Update asset data
            $assetBarang->update([
                // Data Asset
                'nama_asset' => $validated['nama_asset'],
                'kode_bmd' => $validated['kode_bmd'],
                'nomor_seri' => $validated['nomor_seri'],
                'periode_pemeliharaan' => $validated['periode_pemeliharaan'],

                // Status back to aktif
                'status' => 'aktif',

                // Riwayat Pemeliharaan
                'tanggal_pemeliharaan' => $validated['tanggal_realisasi_pemeliharaan'],
                'keterangan_pemeliharaan' => $validated['catatan_teknis_pemeliharaan'],
                'harga_pemeliharaan' => $validated['biaya_pemeliharaan'],
                'bukti_pemeliharaan' => $validated['bukti_pemeliharaan'] ?? $assetBarang->bukti_pemeliharaan,

                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            // Log riwayat pemeliharaan ke tabel terpisah
            AssetMaintenanceLog::create([
                'asset_id' => $assetBarang->id,
                'tanggal_realisasi' => $validated['tanggal_realisasi_pemeliharaan'],
                'vendor_id' => $validated['vendor_id'],
                'biaya' => $validated['biaya_pemeliharaan'] ?? 0,
                'catatan_teknis' => $validated['catatan_teknis_pemeliharaan'],
                'jenis_pemeliharaan' => $validated['jenis_pemeliharaan'],
                'bukti' => $validated['bukti_pemeliharaan'] ?? $assetBarang->bukti_pemeliharaan,
                'status' => 'selesai',
                // 'created_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->back()
                ->with('success', 'Pemeliharaan selesai dan data asset berhasil diperbarui');
        } catch (Exception $e) {
            Log::error('Error completing maintenance for asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menyelesaikan pemeliharaan: ' . $e->getMessage());
        }
    }
    /**
     * PROPOSE DECOMMISSION
     * Changed to use pending_decommission status for verification flow
     */
    public function proposeDecommission(Request $request, Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'aktif') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status aktif yang dapat diajukan decommission');
            }

            $assetBarang->update([
                'status' => 'pending_decommission',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->route('asset-barang.index')
                ->with('success', 'Pengajuan decommission berhasil. Asset akan dinonaktifkan setelah disetujui verifikator.');
        } catch (Exception $e) {
            Log::error('Error proposing decommission for asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal mengajukan decommission: ' . $e->getMessage());
        }
    }

    /**
     * APPROVE DECOMMISSION
     * Verifikator approves decommission: pending_decommission -> non_aktif
     */
    public function approveDecommission(Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'pending_decommission') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pending decommission yang dapat disetujui');
            }

            // Check if verifikator has access to this dinas
            $userRole = $user->role->nama ?? null;
            if ($userRole === 'verifikator') {
                $assetDinasId = $assetBarang->unitKerja ? $assetBarang->unitKerja->dinas_id : null;
                if ($user->unitKerja->dinas_id !== $assetDinasId) {
                    return redirect()
                        ->back()
                        ->with('error', 'Anda hanya dapat menyetujui asset dari dinas Anda');
                }
            }

            $assetBarang->update([
                'status' => 'non_aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->back()
                ->with('success', 'Decommission asset disetujui. Status asset diubah menjadi non-aktif.');
        } catch (Exception $e) {
            Log::error('Error approving decommission for asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menyetujui decommission: ' . $e->getMessage());
        }
    }

    /**
     * REJECT DECOMMISSION
     * Verifikator rejects decommission: pending_decommission -> aktif
     */
    public function rejectDecommission(Request $request, Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'pending_decommission') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pending decommission yang dapat ditolak');
            }

            // Check if verifikator has access to this dinas
            $userRole = $user->role->nama ?? null;
            if ($userRole === 'verifikator') {
                $assetDinasId = $assetBarang->unitKerja ? $assetBarang->unitKerja->dinas_id : null;
                if ($user->unitKerja->dinas_id !== $assetDinasId) {
                    return redirect()
                        ->back()
                        ->with('error', 'Anda hanya dapat menolak asset dari dinas Anda');
                }
            }

            $assetBarang->update([
                'status' => 'aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->back()
                ->with('success', 'Pengajuan decommission ditolak. Asset kembali aktif.');
        } catch (Exception $e) {
            Log::error('Error rejecting decommission for asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menolak decommission: ' . $e->getMessage());
        }
    }

    /**
     * VERIFY DECOMMISSION (Approve or Reject)
     */
    public function verifyDecommission(Request $request, Asset $assetBarang): RedirectResponse
    {
        $approved = $request->input('approved');

        if ($approved == '1' || $approved === true) {
            return $this->approveDecommission($assetBarang);
        } else {
            return $this->rejectDecommission($request, $assetBarang);
        }
    }

    /**
     * PROPOSE DISPOSAL
     * Changed to use pending_disposal status for verification flow
     */
    public function proposeDisposal(Request $request, Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'non_aktif') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status non-aktif yang dapat diajukan disposal');
            }

            $assetBarang->update([
                'status' => 'pending_disposal',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->route('asset-barang.index')
                ->with('success', 'Pengajuan disposal berhasil. Asset akan dihapus setelah disetujui verifikator.');
        } catch (Exception $e) {
            Log::error('Error proposing disposal for asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal mengajukan disposal: ' . $e->getMessage());
        }
    }

    /**
     * APPROVE DISPOSAL
     * Verifikator approves disposal: pending_disposal -> dihapus
     */
    public function approveDisposal(Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'pending_disposal') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pending disposal yang dapat disetujui');
            }

            // Check if verifikator has access to this dinas
            $userRole = $user->role->nama ?? null;
            if ($userRole === 'verifikator') {
                $assetDinasId = $assetBarang->unitKerja ? $assetBarang->unitKerja->dinas_id : null;
                if ($user->unitKerja->dinas_id !== $assetDinasId) {
                    return redirect()
                        ->back()
                        ->with('error', 'Anda hanya dapat menyetujui asset dari dinas Anda');
                }
            }

            $assetBarang->update([
                'status' => 'dihapus',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->back()
                ->with('success', 'Disposal asset disetujui. Asset telah dihapus dari inventaris.');
        } catch (Exception $e) {
            Log::error('Error approving disposal for asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menyetujui disposal: ' . $e->getMessage());
        }
    }

    /**
     * REJECT DISPOSAL
     * Verifikator rejects disposal: pending_disposal -> non_aktif
     */
    public function rejectDisposal(Request $request, Asset $assetBarang): RedirectResponse
    {
        try {
            $user = Auth::user();

            if ($assetBarang->status !== 'pending_disposal') {
                return redirect()
                    ->back()
                    ->with('error', 'Hanya asset dengan status pending disposal yang dapat ditolak');
            }

            // Check if verifikator has access to this dinas
            $userRole = $user->role->nama ?? null;
            if ($userRole === 'verifikator') {
                $assetDinasId = $assetBarang->unitKerja ? $assetBarang->unitKerja->dinas_id : null;
                if ($user->unitKerja->dinas_id !== $assetDinasId) {
                    return redirect()
                        ->back()
                        ->with('error', 'Anda hanya dapat menolak asset dari dinas Anda');
                }
            }

            $assetBarang->update([
                'status' => 'non_aktif',
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            return redirect()
                ->back()
                ->with('success', 'Pengajuan disposal ditolak. Asset tetap non-aktif.');
        } catch (Exception $e) {
            Log::error('Error rejecting disposal for asset barang: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menolak disposal: ' . $e->getMessage());
        }
    }

    /**
     * VERIFY DISPOSAL (Approve or Reject)
     */
    public function verifyDisposal(Request $request, Asset $assetBarang): RedirectResponse
    {
        $approved = $request->input('approved');

        if ($approved == '1' || $approved === true) {
            return $this->approveDisposal($assetBarang);
        } else {
            return $this->rejectDisposal($request, $assetBarang);
        }
    }

    /**
     * EXPORT ASSET BARANG
     */
    public function export(Request $request)
    {
        $fileName = 'asset-barang-' . date('Y-m-d-His') . '.xlsx';
        return Excel::download(new AssetBarangExport($request), $fileName);
    }

    /**
     * Display lifecycle history for an asset
     */
    public function lifecycleHistory(Asset $assetBarang)
    {
        $assetBarang->load([
            // 'lokasi',
            // 'dinas',
            // 'assetBarang.penanggungJawab',

            'assetBarang.vendor',
            'assetBarang.subKategori',
            'assetBarang',
            'pengusulPenghentian',
            'verifikatorPenghentian',
            'pengusulPembuangan',
            'verifikatorPembuangan',
            'unitKerja.dinas',
        ]);

        // Get lifecycle events/history
        $history = \App\Models\AssetLifecycleLog::where('asset_id', $assetBarang->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.asset-barang.lifecycle-history', compact('assetBarang', 'history'));
    }
}
