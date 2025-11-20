<?php

namespace App\Http\Controllers\Diskominfo;

use App\Http\Controllers\Controller;
use App\Models\RiskSetting;
use App\Models\RiskMatrixConfig;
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
        $kategoriRisiko = RiskSetting::kategoriRisiko()->get();
        $areaDampak = RiskSetting::areaDampak()->get();
        $levelPossibility = RiskSetting::levelPossibility()->get();
        $levelImpact = RiskSetting::levelImpact()->get();

        // Check user role to determine which view to show
        $userRole = Auth::user()->role->name ?? null;
        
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
     * Show the form for creating a new risk setting.
     */
    public function create()
    {
        return view('diskominfo.risk_settings.create');
    }

    /**
     * Store a newly created risk setting.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:kategori_risiko,area_dampak,level_possibility,level_impact',
            'value' => 'nullable|integer|min:1|max:5',
            'description' => 'nullable|string',
            'sasaran_spbe_text' => 'nullable|string',
            'struktur_pelaksana_text' => 'nullable|string',
            'order_index' => 'nullable|integer',
            'selera_risiko_min' => 'nullable|integer|min:1|max:25',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['is_active'] = true;

        // Set order_index otomatis jika tidak diisi
        if (!isset($data['order_index'])) {
            $maxOrder = RiskSetting::where('type', $data['type'])->max('order_index');
            $data['order_index'] = ($maxOrder ?? 0) + 1;
        }

        RiskSetting::create($data);

        return redirect()->route('diskominfo.risk-settings.index')
            ->with('success', 'Konfigurasi risiko berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified risk setting.
     */
    public function edit(RiskSetting $riskSetting)
    {
        return view('diskominfo.risk_settings.edit', compact('riskSetting'));
    }

    /**
     * Update the specified risk setting.
     */
    public function update(Request $request, RiskSetting $riskSetting)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'value' => 'nullable|integer|min:1|max:5',
            'description' => 'nullable|string',
            'sasaran_spbe_text' => 'nullable|string',
            'struktur_pelaksana_text' => 'nullable|string',
            'order_index' => 'nullable|integer',
            'selera_risiko_min' => 'nullable|integer|min:1|max:25',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $riskSetting->update($validator->validated());

        return redirect()->route('diskominfo.risk-settings.index')
            ->with('success', 'Konfigurasi risiko berhasil diperbarui');
    }

    /**
     * Remove the specified risk setting.
     */
    public function destroy(RiskSetting $riskSetting)
    {
        try {
            $riskSetting->delete();
            return redirect()->route('diskominfo.risk-settings.index')
                ->with('success', 'Konfigurasi risiko berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('diskominfo.risk-settings.index')
                ->with('error', 'Gagal menghapus konfigurasi risiko. Data mungkin sedang digunakan.');
        }
    }

    /**
     * Display the risk matrix configuration.
     */
    public function matrix()
    {
        $kategoriRisiko = RiskSetting::kategoriRisiko()->get();
        $levelKemungkinan = RiskSetting::levelPossibility()->orderBy('value', 'asc')->get();
        $levelDampak = RiskSetting::levelImpact()->orderBy('value', 'asc')->get();
        $matrixConfigs = RiskMatrixConfig::all();
        
        // Check user role to determine which view to show
        $userRole = Auth::user()->role->name ?? null;
        
        if ($userRole === 'diskominfo') {
            // Editable matrix view for Diskominfo
            $matrixGrid = RiskMatrixConfig::getMatrixGrid();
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
            'matrix.*.level_possibility' => 'required|integer|min:1|max:5',
            'matrix.*.level_impact' => 'required|integer|min:1|max:5',
            'matrix.*.besaran_risiko' => 'required|integer|min:1|max:25',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            foreach ($request->matrix as $matrixData) {
                $besaran = $matrixData['besaran_risiko'];
                
                RiskMatrixConfig::updateOrCreate(
                    [
                        'level_possibility' => $matrixData['level_possibility'],
                        'level_impact' => $matrixData['level_impact'],
                    ],
                    [
                        'besaran_risiko' => $besaran,
                        'risk_category' => RiskMatrixConfig::getRiskCategory($besaran),
                        'color_code' => RiskMatrixConfig::getColorCode($besaran),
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
     * Initialize default risk settings and matrix.
     */
    public function initialize()
    {
        try {
            DB::beginTransaction();

            // Initialize default kategori risiko
            $defaultKategori = [
                ['name' => 'Strategis', 'selera_risiko_min' => 10, 'order_index' => 1],
                ['name' => 'Operasional', 'selera_risiko_min' => 8, 'order_index' => 2],
                ['name' => 'Keamanan Informasi', 'selera_risiko_min' => 5, 'order_index' => 3],
                ['name' => 'Kepatuhan', 'selera_risiko_min' => 6, 'order_index' => 4],
            ];

            foreach ($defaultKategori as $kategori) {
                RiskSetting::firstOrCreate(
                    ['name' => $kategori['name'], 'type' => RiskSetting::TYPE_KATEGORI_RISIKO],
                    array_merge($kategori, ['type' => RiskSetting::TYPE_KATEGORI_RISIKO, 'is_active' => true])
                );
            }

            // Initialize default area dampak
            $defaultAreaDampak = [
                ['name' => 'Layanan Publik', 'order_index' => 1],
                ['name' => 'Keuangan', 'order_index' => 2],
                ['name' => 'Reputasi', 'order_index' => 3],
                ['name' => 'Operasional', 'order_index' => 4],
                ['name' => 'Teknologi', 'order_index' => 5],
            ];

            foreach ($defaultAreaDampak as $area) {
                RiskSetting::firstOrCreate(
                    ['name' => $area['name'], 'type' => RiskSetting::TYPE_AREA_DAMPAK],
                    array_merge($area, ['type' => RiskSetting::TYPE_AREA_DAMPAK, 'is_active' => true])
                );
            }

            // Initialize level possibility
            $levelLabels = [
                1 => 'Sangat Rendah',
                2 => 'Rendah',
                3 => 'Sedang',
                4 => 'Tinggi',
                5 => 'Sangat Tinggi',
            ];

            foreach ($levelLabels as $value => $name) {
                RiskSetting::firstOrCreate(
                    ['value' => $value, 'type' => RiskSetting::TYPE_LEVEL_POSSIBILITY],
                    [
                        'name' => $name,
                        'type' => RiskSetting::TYPE_LEVEL_POSSIBILITY,
                        'value' => $value,
                        'order_index' => $value,
                        'is_active' => true,
                    ]
                );

                RiskSetting::firstOrCreate(
                    ['value' => $value, 'type' => RiskSetting::TYPE_LEVEL_IMPACT],
                    [
                        'name' => $name,
                        'type' => RiskSetting::TYPE_LEVEL_IMPACT,
                        'value' => $value,
                        'order_index' => $value,
                        'is_active' => true,
                    ]
                );
            }

            // Initialize risk matrix (5x5)
            for ($possibility = 1; $possibility <= 5; $possibility++) {
                for ($impact = 1; $impact <= 5; $impact++) {
                    $besaran = $possibility * $impact;
                    
                    RiskMatrixConfig::firstOrCreate(
                        [
                            'level_possibility' => $possibility,
                            'level_impact' => $impact,
                        ],
                        [
                            'besaran_risiko' => $besaran,
                            'risk_category' => RiskMatrixConfig::getRiskCategory($besaran),
                            'color_code' => RiskMatrixConfig::getColorCode($besaran),
                        ]
                    );
                }
            }

            DB::commit();

            return redirect()->route('diskominfo.risk-settings.index')
                ->with('success', 'Data konfigurasi risiko default berhasil diinisialisasi');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menginisialisasi data: ' . $e->getMessage());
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
