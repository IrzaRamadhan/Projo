<?php

namespace App\Http\Controllers\Diskominfo;

use App\Http\Controllers\Controller;
use App\Models\RiskAssessment;
use App\Models\RiskSetting;
use App\Models\RiskMatrixConfig;
use App\Models\Dinas;
use App\Models\User;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiskAssessmentController extends Controller
{
    /**
     * Display a listing of risk assessments
     */
    public function index()
    {
        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        $query = RiskAssessment::with([
            'dinas',
            'user',
            'asset',
            'pic',
            'areaDampak',
            'levelKemungkinan',
            'levelDampak',
            'kategoriRisiko'
        ]);

        // Role-based filtering
        if (in_array($userRole, ['opd', 'admin dinas']) && $user->dinas_id) {
            // $query->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
        }

        $assessments = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('risk_assessments.index', compact('assessments'));
    }

    /**
     * Show the form for creating a new risk assessment
     */
    public function create()
    {
        $user = Auth::user();
        $userRole = $user->role->nama ?? null;

        // Get dinas based on role
        if (in_array($userRole, ['opd', 'admin dinas']) && $user->dinas_id) {
            $dinas = Dinas::where('id', $user->dinas_id)->get();
            // Filter assets by user's dinas
            // $assets = Asset::where('dinas_id', $user->dinas_id)->get(); // TODO: Field removed from migration
        } else {
            $dinas = Dinas::all();
            // Get all assets for diskominfo
            $assets = Asset::all();
        }

        // Get users for PIC
        $users = User::whereHas('role', function($query) {
            $query->whereNotIn('name', ['auditor']);
        })->get();

        // Get risk settings
        $areaDampak = RiskSetting::areaDampak()->get();
        $levelKemungkinan = RiskSetting::levelPossibility()->orderBy('value', 'asc')->get();
        $levelDampak = RiskSetting::levelImpact()->orderBy('value', 'asc')->get();
        $kategoriRisiko = RiskSetting::kategoriRisiko()->get();

        return view('risk_assessments.create', compact(
            'dinas',
            'assets',
            'users',
            'areaDampak',
            'levelKemungkinan',
            'levelDampak',
            'kategoriRisiko'
        ));
    }

    /**
     * Store a newly created risk assessment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_risiko' => 'required|string|max:255',
            'deskripsi_risiko' => 'required|string',
            // 'dinas_id' => 'required|exists:dinas,id', // TODO: Field removed from migration
            'asset_id' => 'required|exists:assets,id',
            'area_dampak_id' => 'required|exists:risk_settings,id',
            'level_kemungkinan_id' => 'required|exists:risk_settings,id',
            'level_dampak_id' => 'required|exists:risk_settings,id',
            'penyebab_risiko' => 'nullable|string',
            'dampak_risiko' => 'nullable|string',
            'mitigasi_risiko' => 'nullable|string',
            'rencana_tindak_lanjut' => 'nullable|string',
            'pic_id' => 'nullable|exists:users,id',
            'target_date' => 'nullable|date',
            'status' => 'required|in:draft,active,mitigated,closed',
        ]);

        try {
            DB::beginTransaction();

            // Get level values
            $levelKemungkinan = RiskSetting::find($validated['level_kemungkinan_id']);
            $levelDampak = RiskSetting::find($validated['level_dampak_id']);
            
            // Get besaran risiko from matrix config
            $besaranRisiko = RiskMatrixConfig::getBesaranRisiko(
                $levelKemungkinan->value, 
                $levelDampak->value
            );
            
            // Get kategori risiko from matrix config
            $matrixConfig = RiskMatrixConfig::where('level_possibility', $levelKemungkinan->value)
                ->where('level_impact', $levelDampak->value)
                ->first();

            $validated['user_id'] = Auth::id();
            $validated['besaran_risiko'] = $besaranRisiko;
            $validated['kategori_risiko_id'] = $matrixConfig ? $matrixConfig->kategori_risiko_id : null;

            RiskAssessment::create($validated);

            DB::commit();

            return redirect()->route('risk-assessments.index')
                ->with('success', 'Penilaian risiko berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan penilaian risiko: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified risk assessment
     */
    public function show(RiskAssessment $riskAssessment)
    {
        $riskAssessment->load([
            'dinas',
            'user',
            'asset',
            'pic',
            'areaDampak',
            'levelKemungkinan',
            'levelDampak',
            'kategoriRisiko'
        ]);

        return view('risk_assessments.show', compact('riskAssessment'));
    }

    /**
     * Remove the specified risk assessment (Diskominfo only)
     */
    public function destroy(RiskAssessment $riskAssessment)
    {
        try {
            $riskAssessment->delete();
            return redirect()->route('risk-assessments.index')
                ->with('success', 'Penilaian risiko berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus penilaian risiko');
        }
    }
}
