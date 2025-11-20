<?php

namespace App\Services;

use App\Models\RiskSetting;
use App\Models\RiskMatrixConfig;
use Exception;

class RiskCalculationService
{
    /**
     * Menghitung risiko berdasarkan level kemungkinan dan dampak
     *
     * @param int $possibility Level kemungkinan (1-5)
     * @param int $impact Level dampak (1-5)
     * @param int $riskSettingKategoriId ID kategori risiko
     * @return array ['besaran_risiko' => int, 'keputusan_penanganan' => string]
     * @throws Exception
     */
    public function calculateRisk(int $possibility, int $impact, int $riskSettingKategoriId): array
    {
        // Validasi input
        if ($possibility < 1 || $possibility > 5) {
            throw new Exception('Level kemungkinan harus antara 1-5');
        }

        if ($impact < 1 || $impact > 5) {
            throw new Exception('Level dampak harus antara 1-5');
        }

        // 1. Cari besaran risiko dari risk_matrix_configs
        $besaranRisiko = RiskMatrixConfig::getBesaranRisiko($possibility, $impact);

        // Jika tidak ada di matrix config, hitung langsung (fallback)
        if ($besaranRisiko === null) {
            $besaranRisiko = $possibility * $impact;
        }

        // 2. Ambil selera risiko minimum untuk kategori ini
        $kategori = RiskSetting::find($riskSettingKategoriId);

        if (!$kategori || $kategori->type !== RiskSetting::TYPE_KATEGORI_RISIKO) {
            throw new Exception('Kategori risiko tidak valid');
        }

        $seleraRisikoMin = $kategori->selera_risiko_min ?? 0;

        // 3. Tentukan keputusan penanganan
        // Jika besaran risiko >= selera risiko minimum, maka perlu ditangani
        $keputusanPenanganan = $besaranRisiko >= $seleraRisikoMin ? 'ya' : 'tidak';

        return [
            'besaran_risiko' => $besaranRisiko,
            'keputusan_penanganan' => $keputusanPenanganan,
            'risk_category' => RiskMatrixConfig::getRiskCategory($besaranRisiko),
            'risk_color' => RiskMatrixConfig::getColorCode($besaranRisiko),
        ];
    }

    /**
     * Menghitung prioritas risiko
     * Prioritas lebih tinggi untuk risiko dengan besaran lebih besar
     *
     * @param int $besaranRisiko
     * @return int
     */
    public function calculatePriority(int $besaranRisiko): int
    {
        // Prioritas berdasarkan kategori risiko
        return match(true) {
            $besaranRisiko >= 17 => 4, // Sangat Tinggi
            $besaranRisiko >= 10 => 3, // Tinggi
            $besaranRisiko >= 5 => 2,  // Sedang
            $besaranRisiko >= 1 => 1,  // Rendah
            default => 0,
        };
    }

    /**
     * Mendapatkan rekomendasi penanganan berdasarkan besaran risiko
     *
     * @param int $besaranRisiko
     * @param string $jenisRisiko
     * @return string
     */
    public function getRecommendation(int $besaranRisiko, string $jenisRisiko = 'negatif'): string
    {
        if ($jenisRisiko === 'positif') {
            return match(true) {
                $besaranRisiko >= 17 => 'Prioritas tinggi untuk dimanfaatkan. Alokasikan sumber daya maksimal.',
                $besaranRisiko >= 10 => 'Manfaatkan peluang ini dengan alokasi sumber daya yang memadai.',
                $besaranRisiko >= 5 => 'Evaluasi kelayakan pemanfaatan peluang ini.',
                default => 'Monitor perkembangan peluang ini.',
            };
        }

        // Untuk risiko negatif
        return match(true) {
            $besaranRisiko >= 17 => 'Risiko kritis! Segera lakukan mitigasi dan eskalasi ke pimpinan.',
            $besaranRisiko >= 10 => 'Risiko tinggi. Perlu rencana mitigasi yang komprehensif dan monitoring ketat.',
            $besaranRisiko >= 5 => 'Risiko sedang. Buat rencana mitigasi dan lakukan monitoring berkala.',
            default => 'Risiko rendah. Cukup dilakukan monitoring rutin.',
        };
    }

    /**
     * Validasi data penilaian risiko
     *
     * @param array $data
     * @return array Validation rules
     */
    public function getValidationRules(): array
    {
        return [
            'asset_id' => 'required|exists:assets,id',
            'jenis_risiko' => 'required|in:positif,negatif',
            'kejadian' => 'required|string|max:1000',
            'penyebab' => 'nullable|string|max:1000',
            'dampak' => 'nullable|string|max:1000',
            'risk_setting_kategori_id' => 'required|exists:risk_settings,id',
            'risk_setting_area_dampak_id' => 'nullable|exists:risk_settings,id',
            'level_kemungkinan' => 'required|integer|min:1|max:5',
            'level_dampak' => 'required|integer|min:1|max:5',
            'rencana_penanganan' => 'nullable|string|max:1000',
            'target_penanganan' => 'nullable|date',
        ];
    }

    /**
     * Mendapatkan statistik risiko untuk sebuah asset
     *
     * @param int $assetId
     * @return array
     */
    public function getAssetRiskStatistics(int $assetId): array
    {
        $risks = \App\Models\AssetRisk::where('asset_id', $assetId)->get();

        return [
            'total_risks' => $risks->count(),
            'total_perlu_ditangani' => $risks->where('keputusan_penanganan', 'ya')->count(),
            'total_belum_ditangani' => $risks->where('status_penanganan', 'belum_ditangani')->count(),
            'avg_besaran_risiko' => round($risks->avg('besaran_risiko'), 2),
            'max_besaran_risiko' => $risks->max('besaran_risiko') ?? 0,
            'risiko_positif' => $risks->where('jenis_risiko', 'positif')->count(),
            'risiko_negatif' => $risks->where('jenis_risiko', 'negatif')->count(),
        ];
    }
}
