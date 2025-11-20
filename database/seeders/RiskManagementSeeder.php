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

        // Seed Level Possibility
        $levelLabels = [
            1 => ['name' => 'Sangat Rendah', 'description' => 'Kemungkinan kejadian < 10%'],
            2 => ['name' => 'Rendah', 'description' => 'Kemungkinan kejadian 10-30%'],
            3 => ['name' => 'Sedang', 'description' => 'Kemungkinan kejadian 30-50%'],
            4 => ['name' => 'Tinggi', 'description' => 'Kemungkinan kejadian 50-80%'],
            5 => ['name' => 'Sangat Tinggi', 'description' => 'Kemungkinan kejadian > 80%'],
        ];

        foreach ($levelLabels as $value => $data) {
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

            RiskSetting::firstOrCreate(
                ['value' => $value, 'type' => 'level_impact'],
                [
                    'name' => $data['name'],
                    'type' => 'level_impact',
                    'value' => $value,
                    'description' => str_replace('Kemungkinan kejadian', 'Tingkat dampak', $data['description']),
                    'order_index' => $value,
                    'is_active' => true,
                ]
            );
        }

        // Seed Risk Matrix (5x5)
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

        $this->command->info('✅ Risk Management data seeded successfully!');
        $this->command->info('📊 Created:');
        $this->command->info('   - 4 Kategori Risiko');
        $this->command->info('   - 5 Area Dampak');
        $this->command->info('   - 5 Level Possibility');
        $this->command->info('   - 5 Level Impact');
        $this->command->info('   - 25 Risk Matrix Configs');
    }
}
