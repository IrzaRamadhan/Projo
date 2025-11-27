<?php

namespace App\Http\Controllers\Diskominfo;

use App\Http\Controllers\Controller;
use App\Models\KategoriRisiko;
use App\Models\AreaDampakRisiko;
use App\Models\LevelDampakRisiko;
use App\Models\LevelKemungkinanRisiko;
use App\Models\RisikoMatrix;
use App\Models\PeraturanRisiko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class RiskSettingController extends Controller
{
    /**
     * Display a listing of the risk settings.
     */
    public function index()
    {
        $kategoriRisiko = KategoriRisiko::where('is_active', true)->get();
        $areaDampak = AreaDampakRisiko::where('is_active', true)->get();
        $levelPossibility = LevelKemungkinanRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
        $levelImpact = LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();

        // Check user role to determine which view to show
        $userRole = Auth::user()->role->nama ?? null;
        
        // Diskominfo gets full CRUD view, others get read-only view
        if ($userRole === 'diskominfo') {
            return view('diskominfo.risk_settings.index', compact(
                'kategoriRisiko',
                'areaDampak',
                'levelPossibility',
                'levelImpact'
            ));
        } else {
            // Read-only view for other roles
            return view('risk_settings.index', [
                'kategoriRisiko' => $kategoriRisiko,
                'areaDampak' => $areaDampak,
                'levelKemungkinan' => $levelPossibility,
                'levelDampak' => $levelImpact
            ]);
        }
    }

    /**
     * Display the risk matrix configuration.
     */
    public function matrix()
    {
        $kategoriRisiko = KategoriRisiko::where('is_active', true)->get();
        $levelKemungkinan = LevelKemungkinanRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
        $levelDampak = LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
        $matrixConfigs = RisikoMatrix::all();
        
        // Check user role to determine which view to show
        $userRole = Auth::user()->role->nama ?? null;
        
        if ($userRole === 'diskominfo') {
            // Editable matrix view for Diskominfo
            $matrixGrid = RisikoMatrix::getMatrixGrid();
            return view('diskominfo.risk_settings.matrix', compact('matrixGrid', 'matrixConfigs'));
        } else {
            // Read-only matrix view for other roles
            return view('risk_settings.matrix', compact(
                'kategoriRisiko',
                'levelKemungkinan',
                'levelDampak',
                'matrixConfigs'
            ));
        }
    }

    /**
     * Update the risk matrix configuration.
     */
    public function updateMatrix(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'matrix' => 'required|array',
            'matrix.*.level_kemungkinan_id' => 'required|integer|exists:level_kemungkinan_risiko,id',
            'matrix.*.level_dampak_id' => 'required|integer|exists:level_dampak_risiko,id',
            'matrix.*.besaran' => 'required|integer|min:1|max:25',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            foreach ($request->matrix as $matrixData) {
                $besaran = $matrixData['besaran'];
                
                RisikoMatrix::updateOrCreate(
                    [
                        'level_kemungkinan_id' => $matrixData['level_kemungkinan_id'],
                        'level_dampak_id' => $matrixData['level_dampak_id'],
                    ],
                    [
                        'besaran' => $besaran,
                        'klasifikasi' => RisikoMatrix::getKlasifikasi($besaran),
                    ]
                );
            }

            DB::commit();

            return redirect()->route('diskominfo.risk-settings.matrix')
                ->with('success', 'Matriks risiko berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memperbarui matriks risiko: ' . $e->getMessage());
        }
    }

    /**
     * Display a listing of peraturan risiko.
     */
    public function peraturanIndex()
    {
        $peraturan = PeraturanRisiko::with('creator')->latest()->paginate(20);
        return view('diskominfo.risk_settings.peraturan.index', compact('peraturan'));
    }

    /**
     * Show the form for creating a new peraturan risiko.
     */
    public function peraturanCreate()
    {
        return view('diskominfo.risk_settings.peraturan.create');
    }

    /**
     * Store a newly created peraturan risiko.
     */
    public function peraturanStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_peraturan' => 'required|string|max:255',
            'amanat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['created_by'] = Auth::id();

        PeraturanRisiko::create($data);

        return redirect()->route('diskominfo.risk-settings.peraturan.index')
            ->with('success', 'Peraturan risiko berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified peraturan risiko.
     */
    public function peraturanEdit(PeraturanRisiko $peraturan)
    {
        return view('diskominfo.risk_settings.peraturan.edit', compact('peraturan'));
    }

    /**
     * Update the specified peraturan risiko.
     */
    public function peraturanUpdate(Request $request, PeraturanRisiko $peraturan)
    {
        $validator = Validator::make($request->all(), [
            'nama_peraturan' => 'required|string|max:255',
            'amanat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $peraturan->update($validator->validated());

        return redirect()->route('diskominfo.risk-settings.peraturan.index')
            ->with('success', 'Peraturan risiko berhasil diperbarui');
    }

    /**
     * Remove the specified peraturan risiko.
     */
    public function peraturanDestroy(PeraturanRisiko $peraturan)
    {
        try {
            $peraturan->delete();
            return redirect()->route('diskominfo.risk-settings.peraturan.index')
                ->with('success', 'Peraturan risiko berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('diskominfo.risk-settings.peraturan.index')
                ->with('error', 'Gagal menghapus peraturan risiko.');
        }
    }
}
