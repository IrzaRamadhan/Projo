<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JabatanKompetensi;
use Illuminate\Support\Facades\DB;

class LikelihoodController extends Controller
{
    /**
     * Calculate likelihood based on certificates and position
     */
    public function calculateLikelihood(Request $request)
    {
        $request->validate([
            'jabatan_id' => 'required|integer|exists:jabatan,id',
            'kompetensi_ids' => 'array',
            'kompetensi_ids.*' => 'integer|exists:kompetensi,id'
        ]);

        $jabatanId = $request->input('jabatan_id');
        $kompetensiIds = $request->input('kompetensi_ids', []);

        // Calculate competency points
        $poin = 0;

        foreach ($kompetensiIds as $kompetensiId) {
            // Check if competency is relevant to position
            $map = DB::table('jabatan_kompetensi')
                ->where('jabatan_id', $jabatanId)
                ->where('kompetensi_id', $kompetensiId)
                ->first();

            if (!$map) {
                continue; // not relevant
            }

            // core = 1, supportive = 0.5
            $poin += $map->is_core ? 1 : 0.5;
        }

        // Calculate likelihood based on points
        $likelihood = $this->getLikelihoodFromPoints($poin);

        return response()->json([
            'success' => true,
            'likelihood' => $likelihood,
            'points' => $poin,
            'debug' => [
                'jabatan_id' => $jabatanId,
                'kompetensi_ids' => $kompetensiIds,
                'relevant_competencies' => $this->getRelevantCompetencies($jabatanId, $kompetensiIds)
            ]
        ]);
    }

    /**
     * Get likelihood value from competency points
     */
    private function getLikelihoodFromPoints($poin)
    {
        if ($poin >= 3.5) return 1; // sangat rendah
        if ($poin >= 2.5) return 2;
        if ($poin >= 1.5) return 3;
        if ($poin >= 0.5) return 4;
        return 5; // sangat tinggi
    }

    /**
     * Get relevant competencies for debugging
     */
    private function getRelevantCompetencies($jabatanId, $kompetensiIds)
    {
        return DB::table('jabatan_kompetensi')
            ->join('kompetensi', 'jabatan_kompetensi.kompetensi_id', '=', 'kompetensi.id')
            ->where('jabatan_kompetensi.jabatan_id', $jabatanId)
            ->whereIn('jabatan_kompetensi.kompetensi_id', $kompetensiIds)
            ->select(
                'kompetensi.nama',
                'jabatan_kompetensi.is_core',
                DB::raw('CASE WHEN jabatan_kompetensi.is_core = 1 THEN 1.0 ELSE 0.5 END as points')
            )
            ->get();
    }
}
