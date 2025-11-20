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
     * @param int|null $riskSettingKategoriId ID kategori risiko
     * @return array ['besaran_risiko' => int, 'keputusan_penanganan' => string, 'risk_category' => string, 'color_code' => string, 'tingkat_risiko_saat_ini' => string]
     * @throws Exception
     */
    public function calculateRisk(int $possibility, int $impact, ?int $riskSettingKategoriId = null): array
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

        // 2. Dapatkan kategori dan warna risiko
        $riskCategory = RiskMatrixConfig::getRiskCategory($besaranRisiko);
        $colorCode = RiskMatrixConfig::getColorCode($besaranRisiko);

        // 3. Tentukan tingkat risiko saat ini (sesuai PermenPANRB)
        $tingkatRisikoSaatIni = $this->determineTingkatRisiko($besaranRisiko);

        // 4. Tentukan keputusan penanganan
        $keputusanPenanganan = 'tidak'; // default
        
        if ($riskSettingKategoriId) {
            $keputusanPenanganan = $this->checkRiskAppetite($besaranRisiko, $riskSettingKategoriId);
        }

        return [
            'besaran_risiko' => $besaranRisiko,
            'keputusan_penanganan' => $keputusanPenanganan,
            'risk_category' => $riskCategory,
            'color_code' => $colorCode,
            'tingkat_risiko_saat_ini' => $tingkatRisikoSaatIni,
        ];
    }

    /**
     * Menentukan tingkat risiko saat ini berdasarkan besaran risiko
     * Sesuai PermenPANRB No. 5/2020
     * 
     * @param int $besaranRisiko
     * @return string 'sangat rendah', 'rendah', 'sedang', 'tinggi', 'sangat tinggi'
     */
    public function determineTingkatRisiko(int $besaranRisiko): string
    {
        return match(true) {
            $besaranRisiko >= 20 => 'sangat tinggi',  // 20-25
            $besaranRisiko >= 15 => 'tinggi',          // 15-19
            $besaranRisiko >= 10 => 'sedang',          // 10-14
            $besaranRisiko >= 5 => 'rendah',           // 5-9
            default => 'sangat rendah',                 // 1-4
        };
    }

    /**
     * Mengecek apakah risiko perlu ditangani berdasarkan selera risiko
     * 
     * @param int $besaranRisiko Besaran risiko yang dihitung
     * @param int $kategoriId ID Kategori Risiko dari risk_settings
     * @return string 'ya' atau 'tidak'
     */
    public function checkRiskAppetite(int $besaranRisiko, int $kategoriId): string
    {
        // Ambil setting kategori risiko
        $kategoriSetting = RiskSetting::where('id', $kategoriId)
            ->where('type', RiskSetting::TYPE_KATEGORI_RISIKO)
            ->first();

        if (!$kategoriSetting) {
            // Jika tidak ada setting, default perlu ditangani untuk risiko sedang ke atas
            return $besaranRisiko >= 11 ? 'ya' : 'tidak';
        }

        // Jika besaran risiko >= selera_risiko_min, maka perlu ditangani
        if ($kategoriSetting->selera_risiko_min !== null) {
            return $besaranRisiko >= $kategoriSetting->selera_risiko_min ? 'ya' : 'tidak';
        }

        // Default: gunakan logika sederhana berdasarkan kategori
        // Risiko Sedang ke atas (besaran >= 11) perlu ditangani
        return $besaranRisiko >= 11 ? 'ya' : 'tidak';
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
     * Mendapatkan rekomendasi opsi penanganan berdasarkan jenis dan besaran risiko
     * 
     * @param string $jenisRisiko 'positif' atau 'negatif'
     * @param int $besaranRisiko
     * @return array
     */
    public function getRecommendedOptions(string $jenisRisiko, int $besaranRisiko): array
    {
        if ($jenisRisiko === 'positif') {
            // Risiko Positif (Peluang)
            return [
                'eksploitasi' => 'Eksploitasi - Manfaatkan peluang sepenuhnya',
                'peningkatan' => 'Peningkatan - Tingkatkan kemungkinan/dampak positif',
                'terima' => 'Terima - Terima peluang tanpa tindakan khusus',
            ];
        } else {
            // Risiko Negatif (Ancaman)
            $options = [
                'mitigasi' => 'Mitigasi - Kurangi kemungkinan atau dampak',
                'transfer' => 'Transfer - Alihkan risiko ke pihak lain',
                'hindari' => 'Hindari - Hentikan aktivitas penyebab risiko',
                'terima' => 'Terima - Terima risiko tanpa tindakan',
            ];

            // Tambahkan eskalasi untuk risiko tinggi
            if ($besaranRisiko >= 16) {
                $options['eskalasi'] = 'Eskalasi - Laporkan ke manajemen lebih tinggi';
            }

            return $options;
        }
    }

    /**
     * Validasi kelengkapan data penilaian risiko
     * 
     * @param array $data
     * @return array ['valid' => bool, 'errors' => array]
     */
    public function validateRiskAssessment(array $data): array
    {
        $errors = [];

        // Validasi Identifikasi Risiko
        if (empty($data['judul_risiko'])) {
            $errors[] = 'Judul Risiko wajib diisi';
        }
        if (empty($data['deskripsi_risiko'])) {
            $errors[] = 'Deskripsi Risiko wajib diisi';
        }
        if (empty($data['jenis_risiko'])) {
            $errors[] = 'Jenis Risiko wajib dipilih';
        }

        // Validasi Analisis Risiko
        if (empty($data['level_kemungkinan_id'])) {
            $errors[] = 'Level Kemungkinan wajib dipilih';
        }
        if (empty($data['level_dampak_id'])) {
            $errors[] = 'Level Dampak wajib dipilih';
        }
        if (empty($data['penyebab_risiko'])) {
            $errors[] = 'Penyebab Risiko wajib diisi';
        }
        if (empty($data['dampak_risiko'])) {
            $errors[] = 'Dampak Risiko wajib diisi';
        }
        if (empty($data['sistem_pengendalian'])) {
            $errors[] = 'Sistem Pengendalian wajib diisi';
        }

        // Validasi Penanganan Risiko (jika keputusan penanganan = 'ya')
        if (isset($data['keputusan_penanganan']) && $data['keputusan_penanganan'] === 'ya') {
            if (empty($data['opsi_penanganan'])) {
                $errors[] = 'Opsi Penanganan wajib dipilih untuk risiko yang perlu ditangani';
            }
            if (empty($data['rencana_tindak_lanjut'])) {
                $errors[] = 'Rencana Tindak Lanjut wajib diisi untuk risiko yang perlu ditangani';
            }
            if (empty($data['pic_id'])) {
                $errors[] = 'Penanggung Jawab wajib dipilih untuk risiko yang perlu ditangani';
            }
            if (empty($data['target_date'])) {
                $errors[] = 'Target Tanggal wajib diisi untuk risiko yang perlu ditangani';
            }
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors,
        ];
    }

    /**
     * Hitung statistik risiko untuk dashboard
     * 
     * @param \Illuminate\Database\Eloquent\Collection $assessments
     * @return array
     */
    public function calculateRiskStatistics($assessments): array
    {
        $stats = [
            'total' => $assessments->count(),
            'by_category' => [
                'Sangat Rendah' => 0,
                'Rendah' => 0,
                'Sedang' => 0,
                'Tinggi' => 0,
                'Sangat Tinggi' => 0,
            ],
            'by_status' => [
                'draft' => 0,
                'active' => 0,
                'mitigated' => 0,
                'closed' => 0,
            ],
            'need_action' => 0,
            'average_besaran' => 0,
        ];

        if ($stats['total'] === 0) {
            return $stats;
        }

        $totalBesaran = 0;

        foreach ($assessments as $assessment) {
            // Hitung kategori
            if ($assessment->besaran_risiko) {
                $category = RiskMatrixConfig::getRiskCategory($assessment->besaran_risiko);
                if (isset($stats['by_category'][$category])) {
                    $stats['by_category'][$category]++;
                }
                $totalBesaran += $assessment->besaran_risiko;
            }

            // Hitung status
            if (isset($stats['by_status'][$assessment->status])) {
                $stats['by_status'][$assessment->status]++;
            }

            // Hitung yang perlu ditangani
            if ($assessment->keputusan_penanganan === 'ya') {
                $stats['need_action']++;
            }
        }

        $stats['average_besaran'] = round($totalBesaran / $stats['total'], 2);

        return $stats;
    }

}
