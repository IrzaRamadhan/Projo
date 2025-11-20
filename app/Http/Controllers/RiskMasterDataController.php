<?php

namespace App\Http\Controllers;

use App\Models\RiskSetting;
use App\Models\RiskMatrixConfig;
use Illuminate\Http\Request;

class RiskMasterDataController extends Controller
{
    /**
     * Display the risk master data (read-only for OPD)
     */
    public function index()
    {
        // Get all risk settings grouped by type
        $sasaranSpbe = RiskSetting::where('type', 'sasaran_spbe')
            ->where('is_active', true)
            ->orderBy('order_index')
            ->get();
            
        $kategoriRisiko = RiskSetting::where('type', 'kategori_risiko')
            ->where('is_active', true)
            ->orderBy('order_index')
            ->get();
            
        $areaDampak = RiskSetting::where('type', 'area_dampak')
            ->where('is_active', true)
            ->orderBy('order_index')
            ->get();
            
        $levelKemungkinan = RiskSetting::where('type', 'level_possibility')
            ->where('is_active', true)
            ->orderBy('value')
            ->get();
            
        $levelDampak = RiskSetting::where('type', 'level_impact')
            ->where('is_active', true)
            ->orderBy('value')
            ->get();
            
        // Get risk matrix configuration
        $riskMatrix = RiskMatrixConfig::orderBy('level_possibility')
            ->orderBy('level_impact')
            ->get();
            
        return view('risk_master_data.index', compact(
            'sasaranSpbe',
            'kategoriRisiko',
            'areaDampak',
            'levelKemungkinan',
            'levelDampak',
            'riskMatrix'
        ));
    }
}
