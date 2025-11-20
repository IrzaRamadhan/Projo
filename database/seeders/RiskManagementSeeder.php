<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RiskSetting;
use App\Models\RiskMatrixConfig;

class RiskManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Sasaran SPBE (Sistem Pemerintahan Berbasis Elektronik)
        $sasaranSpbe = [
            ['name' => 'Tata Kelola SPBE', 'order_index' => 1, 'description' => 'Sasaran terkait tata kelola dan manajemen SPBE'],
            ['name' => 'Layanan SPBE', 'order_index' => 2, 'description' => 'Sasaran terkait pengembangan layanan berbasis elektronik'],
            ['name' => 'Infrastruktur SPBE', 'order_index' => 3, 'description' => 'Sasaran terkait infrastruktur teknologi informasi'],
            ['name' => 'Aplikasi SPBE', 'order_index' => 4, 'description' => 'Sasaran terkait pengembangan aplikasi dan sistem'],
            ['name' => 'Keamanan SPBE', 'order_index' => 5, 'description' => 'Sasaran terkait keamanan informasi dan sistem'],
            ['name' => 'Sumber Daya SPBE', 'order_index' => 6, 'description' => 'Sasaran terkait SDM dan kompetensi SPBE'],
        ];

        foreach ($sasaranSpbe as $sasaran) {
            RiskSetting::firstOrCreate(
                ['name' => $sasaran['name'], 'type' => 'sasaran_spbe'],
                array_merge($sasaran, ['type' => 'sasaran_spbe', 'is_active' => true])
            );
        }

        // Seed Kategori Risiko
        $kategoriRisiko = [
            ['name' => 'Strategis', 'selera_risiko_min' => 10, 'order_index' => 1, 'description' => 'Risiko yang berdampak pada pencapaian tujuan strategis organisasi'],
            ['name' => 'Operasional', 'selera_risiko_min' => 8, 'order_index' => 2, 'description' => 'Risiko yang timbul dari proses operasional sehari-hari'],
            ['name' => 'Keamanan Informasi', 'selera_risiko_min' => 5, 'order_index' => 3, 'description' => 'Risiko terkait keamanan data dan informasi'],
            ['name' => 'Kepatuhan', 'selera_risiko_min' => 6, 'order_index' => 4, 'description' => 'Risiko terkait kepatuhan terhadap peraturan dan regulasi'],
        ];

        foreach ($kategoriRisiko as $kategori) {
            RiskSetting::firstOrCreate(
                ['name' => $kategori['name'], 'type' => 'kategori_risiko'],
                array_merge($kategori, ['type' => 'kategori_risiko', 'is_active' => true])
            );
        }

        // Seed Area Dampak
        $areaDampak = [
            ['name' => 'Layanan Publik', 'order_index' => 1, 'description' => 'Dampak terhadap kualitas layanan kepada publik'],
            ['name' => 'Keuangan', 'order_index' => 2, 'description' => 'Dampak terhadap kondisi keuangan organisasi'],
            ['name' => 'Reputasi', 'order_index' => 3, 'description' => 'Dampak terhadap citra dan reputasi organisasi'],
            ['name' => 'Operasional', 'order_index' => 4, 'description' => 'Dampak terhadap kelancaran operasional'],
            ['name' => 'Teknologi', 'order_index' => 5, 'description' => 'Dampak terhadap infrastruktur dan sistem teknologi'],
        ];

        foreach ($areaDampak as $area) {
            RiskSetting::firstOrCreate(
                ['name' => $area['name'], 'type' => 'area_dampak'],
                array_merge($area, ['type' => 'area_dampak', 'is_active' => true])
            );
        }

        // Seed Level Kemungkinan (Possibility)
        $levelKemungkinan = [
            1 => ['name' => 'Hampir Tidak Terjadi', 'description' => 'Kemungkinan kejadian sangat jarang (< 10%)'],
            2 => ['name' => 'Jarang Terjadi', 'description' => 'Kemungkinan kejadian jarang (10-30%)'],
            3 => ['name' => 'Kadang-Kadang Terjadi', 'description' => 'Kemungkinan kejadian kadang-kadang (30-50%)'],
            4 => ['name' => 'Sering Terjadi', 'description' => 'Kemungkinan kejadian sering (50-80%)'],
            5 => ['name' => 'Hampir Pasti Terjadi', 'description' => 'Kemungkinan kejadian hampir pasti (> 80%)'],
        ];

        // Seed Level Dampak (Impact)
        $levelDampak = [
            1 => ['name' => 'Tidak Signifikan', 'description' => 'Dampak sangat kecil dan dapat diabaikan'],
            2 => ['name' => 'Kurang Signifikan', 'description' => 'Dampak kecil, dapat ditangani dengan mudah'],
            3 => ['name' => 'Cukup Signifikan', 'description' => 'Dampak sedang, perlu perhatian'],
            4 => ['name' => 'Signifikan', 'description' => 'Dampak besar, memerlukan tindakan segera'],
            5 => ['name' => 'Sangat Signifikan', 'description' => 'Dampak sangat besar, kritis'],
        ];

        foreach ($levelKemungkinan as $value => $data) {
            RiskSetting::firstOrCreate(
                ['value' => $value, 'type' => 'level_possibility'],
                [
                    'name' => $data['name'],
                    'type' => 'level_possibility',
                    'value' => $value,
                    'description' => $data['description'],
                    'order_index' => $value,
                    'is_active' => true,
                ]
            );
        }

        foreach ($levelDampak as $value => $data) {
            RiskSetting::firstOrCreate(
                ['value' => $value, 'type' => 'level_impact'],
                [
                    'name' => $data['name'],
                    'type' => 'level_impact',
                    'value' => $value,
                    'description' => $data['description'],
                    'order_index' => $value,
                    'is_active' => true,
                ]
            );
        }

        // Seed Risk Matrix (5x5) - Sesuai dengan matriks standar
        for ($possibility = 1; $possibility <= 5; $possibility++) {
            for ($impact = 1; $impact <= 5; $impact++) {
                $besaran = RiskMatrixConfig::getBesaranRisiko($possibility, $impact);
                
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
    }
}
