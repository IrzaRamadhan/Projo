<?php

namespace App\Http\Controllers;

use App\Models\RiskAssessment;
use App\Models\RiskSetting;
use App\Models\AssetBarang;
use App\Models\Dinas;
use App\Models\User;
use App\Services\RiskCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RiskAssessmentController extends Controller
{
    protected $riskService;

    public function __construct(RiskCalculationService $riskService)
    {
        $this->riskService = $riskService;
    }

    /**
     * Display a listing of the resource with role-based scoping.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Query dengan scoping berdasarkan role
        $query = RiskAssessment::with([
            'dinas', 
            'user', 
            'asset', 
            'sasaranSpbe',
            'levelKemungkinan', 
            'levelDampak', 
            'kategoriRisiko',
            'pic'
        ])->byRole($user);

        // Filter berdasarkan parameter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_risiko')) {
            $query->where('jenis_risiko', $request->jenis_risiko);
        }

        if ($request->filled('dinas_id') && $user->hasRole(['diskominfo', 'auditor'])) {
            $query->where('dinas_id', $request->dinas_id);
        }

        if ($request->filled('keputusan_penanganan')) {
            $query->where('keputusan_penanganan', $request->keputusan_penanganan);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $assessments = $query->paginate(20);

        // Hitung statistik
        $allAssessments = RiskAssessment::byRole($user)->get();
        $statistics = $this->riskService->calculateRiskStatistics($allAssessments);

        // Data untuk filter
        $dinasOptions = [];
        if ($user->hasRole(['diskominfo', 'auditor'])) {
            $dinasOptions = Dinas::orderBy('nama')->pluck('nama', 'id');
        }

        return view('risk_assessments.index', compact('assessments', 'statistics', 'dinasOptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Data master untuk form
        $sasaranSpbe = RiskSetting::where('type', 'sasaran_spbe')
            ->where('is_active', true)
            ->orderBy('order_index')
            ->get();
        
        $areaDampak = RiskSetting::areaDampak()->get();
        $levelKemungkinan = RiskSetting::levelPossibility()->get();
        $levelDampak = RiskSetting::levelImpact()->get();
        $kategoriRisiko = RiskSetting::kategoriRisiko()->get();

        // PIC options (users dari dinas yang sama)
        $picOptions = User::where('dinas_id', $user->dinas_id)
            ->orderBy('name')
            ->pluck('name', 'id');

        // Asset options (aset dari dinas yang sama)
        $assetOptions = AssetBarang::whereHas('asset', function($query) use ($user) {
                $query->where('dinas_id', $user->dinas_id);
            })
            ->with('asset')
            ->get()
            ->mapWithKeys(function($assetBarang) {
                return [$assetBarang->id => $assetBarang->asset->nama_asset ?? 'Unknown Asset'];
            });

        return view('risk_assessments.create', compact(
            'sasaranSpbe',
            'areaDampak',
            'levelKemungkinan',
            'levelDampak',
            'kategoriRisiko',
            'picOptions',
            'assetOptions'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'asset_id' => 'nullable|exists:asset_barang,id',
            'sasaran_spbe_id' => 'nullable|exists:risk_settings,id',
            'jenis_risiko' => 'required|in:positif,negatif',
            'judul_risiko' => 'required|string|max:255',
            'deskripsi_risiko' => 'required|string',
            'penyebab_risiko' => 'required|string',
            'dampak_risiko' => 'required|string',
            'sistem_pengendalian' => 'required|string',
            'kontrol_yang_ada' => 'required|string',
            'pemilik_risiko' => 'nullable|string|max:255',
            'area_dampak_id' => 'nullable|exists:risk_settings,id',
            'level_kemungkinan_id' => 'required|exists:risk_settings,id',
            'level_dampak_id' => 'required|exists:risk_settings,id',
            'kategori_risiko_id' => 'required|exists:risk_settings,id',
            'opsi_penanganan' => 'nullable|in:mitigasi,transfer,hindari,terima,eskalasi,eksploitasi,peningkatan',
            'rencana_tindak_lanjut' => 'nullable|string',
            'pic_id' => 'nullable|exists:users,id',
            'target_date' => 'nullable|date',
            'status' => 'nullable|in:draft,active,mitigated,closed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $data = $validator->validated();
            
            // Set dinas dan user
            $data['dinas_id'] = $user->dinas_id;
            $data['user_id'] = $user->id;
            $data['status'] = $data['status'] ?? 'draft';

            // Ambil value level untuk kalkulasi
            $levelKemungkinan = RiskSetting::find($data['level_kemungkinan_id']);
            $levelDampak = RiskSetting::find($data['level_dampak_id']);

            // Hitung risiko menggunakan service
            $riskCalc = $this->riskService->calculateRisk(
                $levelKemungkinan->value,
                $levelDampak->value,
                $data['kategori_risiko_id']
            );

            // Tambahkan hasil kalkulasi
            $data['besaran_risiko'] = $riskCalc['besaran_risiko'];
            $data['keputusan_penanganan'] = $riskCalc['keputusan_penanganan'];
            $data['tingkat_risiko_saat_ini'] = $riskCalc['tingkat_risiko_saat_ini'];

            // Buat assessment
            $assessment = RiskAssessment::create($data);

            DB::commit();

            return redirect()->route('risk-assessments.show', $assessment->id)
                ->with('success', 'Penilaian risiko berhasil dibuat');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal membuat penilaian risiko: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(RiskAssessment $riskAssessment)
    {
        // Check authorization
        $user = Auth::user();
        if (!$user->hasRole(['diskominfo', 'auditor']) && $riskAssessment->dinas_id !== $user->dinas_id) {
            abort(403, 'Anda tidak memiliki akses ke data ini');
        }

        $riskAssessment->load([
            'dinas', 
            'user', 
            'asset', 
            'sasaranSpbe',
            'areaDampak',
            'levelKemungkinan', 
            'levelDampak', 
            'kategoriRisiko',
            'pic'
        ]);

        return view('risk_assessments.show', compact('riskAssessment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RiskAssessment $riskAssessment)
    {
        // Check authorization
        $user = Auth::user();
        if (!$user->hasRole(['diskominfo', 'auditor']) && $riskAssessment->dinas_id !== $user->dinas_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit data ini');
        }

        // Data master untuk form
        $sasaranSpbe = RiskSetting::where('type', 'sasaran_spbe')
            ->where('is_active', true)
            ->orderBy('order_index')
            ->get();
        
        $areaDampak = RiskSetting::areaDampak()->get();
        $levelKemungkinan = RiskSetting::levelPossibility()->get();
        $levelDampak = RiskSetting::levelImpact()->get();
        $kategoriRisiko = RiskSetting::kategoriRisiko()->get();

        // PIC options
        $picOptions = User::where('dinas_id', $riskAssessment->dinas_id)
            ->orderBy('name')
            ->pluck('name', 'id');

        // Asset options
        $assetOptions = AssetBarang::where('dinas_id', $riskAssessment->dinas_id)
            ->orderBy('nama_barang')
            ->get()
            ->pluck('display_name', 'id');

        return view('risk_assessments.edit', compact(
            'riskAssessment',
            'sasaranSpbe',
            'areaDampak',
            'levelKemungkinan',
            'levelDampak',
            'kategoriRisiko',
            'picOptions',
            'assetOptions'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RiskAssessment $riskAssessment)
    {
        // Check authorization
        $user = Auth::user();
        if (!$user->hasRole(['diskominfo', 'auditor']) && $riskAssessment->dinas_id !== $user->dinas_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit data ini');
        }

        $validator = Validator::make($request->all(), [
            'asset_id' => 'nullable|exists:asset_barang,id',
            'sasaran_spbe_id' => 'nullable|exists:risk_settings,id',
            'jenis_risiko' => 'required|in:positif,negatif',
            'judul_risiko' => 'required|string|max:255',
            'deskripsi_risiko' => 'required|string',
            'penyebab_risiko' => 'required|string',
            'dampak_risiko' => 'required|string',
            'sistem_pengendalian' => 'required|string',
            'kontrol_yang_ada' => 'required|string',
            'pemilik_risiko' => 'nullable|string|max:255',
            'area_dampak_id' => 'nullable|exists:risk_settings,id',
            'level_kemungkinan_id' => 'required|exists:risk_settings,id',
            'level_dampak_id' => 'required|exists:risk_settings,id',
            'kategori_risiko_id' => 'required|exists:risk_settings,id',
            'opsi_penanganan' => 'nullable|in:mitigasi,transfer,hindari,terima,eskalasi,eksploitasi,peningkatan',
            'rencana_tindak_lanjut' => 'nullable|string',
            'pic_id' => 'nullable|exists:users,id',
            'target_date' => 'nullable|date',
            'status' => 'nullable|in:draft,active,mitigated,closed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $validator->validated();

            // Ambil value level untuk kalkulasi
            $levelKemungkinan = RiskSetting::find($data['level_kemungkinan_id']);
            $levelDampak = RiskSetting::find($data['level_dampak_id']);

            // Hitung ulang risiko menggunakan service
            $riskCalc = $this->riskService->calculateRisk(
                $levelKemungkinan->value,
                $levelDampak->value,
                $data['kategori_risiko_id']
            );

            // Update hasil kalkulasi
            $data['besaran_risiko'] = $riskCalc['besaran_risiko'];
            $data['keputusan_penanganan'] = $riskCalc['keputusan_penanganan'];
            $data['tingkat_risiko_saat_ini'] = $riskCalc['tingkat_risiko_saat_ini'];

            // Update assessment
            $riskAssessment->update($data);

            DB::commit();

            return redirect()->route('risk-assessments.show', $riskAssessment->id)
                ->with('success', 'Penilaian risiko berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memperbarui penilaian risiko: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RiskAssessment $riskAssessment)
    {
        // Check authorization
        $user = Auth::user();
        if (!$user->hasRole(['diskominfo', 'auditor']) && $riskAssessment->dinas_id !== $user->dinas_id) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus data ini');
        }

        try {
            $riskAssessment->delete();
            return redirect()->route('risk-assessments.index')
                ->with('success', 'Penilaian risiko berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus penilaian risiko');
        }
    }

    /**
     * Calculate risk via AJAX (untuk web monolit)
     */
    public function calculateRisk(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $validator = Validator::make($request->all(), [
            'level_kemungkinan' => 'required|integer|min:1|max:5',
            'level_dampak' => 'required|integer|min:1|max:5',
            'kategori_id' => 'nullable|integer|exists:risk_settings,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->riskService->calculateRisk(
                $request->level_kemungkinan,
                $request->level_dampak,
                $request->kategori_id
            );

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

