<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RiskSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Kategori Risiko
            [
                'name' => 'Risiko Operasional',
                'type' => 'kategori_risiko',
                'value' => 1,
                'description' => 'Risiko yang berkaitan dengan operasional sehari-hari',
                'order_index' => 1,
                'selera_risiko_min' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Risiko Strategis',
                'type' => 'kategori_risiko',
                'value' => 2,
                'description' => 'Risiko yang berdampak pada pencapaian tujuan strategis',
                'order_index' => 2,
                'selera_risiko_min' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Risiko Kepatuhan',
                'type' => 'kategori_risiko',
                'value' => 3,
                'description' => 'Risiko terkait ketidakpatuhan terhadap regulasi',
                'order_index' => 3,
                'selera_risiko_min' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Risiko Keuangan',
                'type' => 'kategori_risiko',
                'value' => 4,
                'description' => 'Risiko yang berdampak pada keuangan',
                'order_index' => 4,
                'selera_risiko_min' => 6,
                'is_active' => true,
            ],

            // Area Dampak
            [
                'name' => 'Layanan Publik',
                'type' => 'area_dampak',
                'value' => 1,
                'description' => 'Dampak terhadap kualitas layanan publik',
                'order_index' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Keuangan',
                'type' => 'area_dampak',
                'value' => 2,
                'description' => 'Dampak finansial/keuangan',
                'order_index' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Reputasi',
                'type' => 'area_dampak',
                'value' => 3,
                'description' => 'Dampak terhadap reputasi organisasi',
                'order_index' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Operasional',
                'type' => 'area_dampak',
                'value' => 4,
                'description' => 'Dampak terhadap operasional',
                'order_index' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Teknologi Informasi',
                'type' => 'area_dampak',
                'value' => 5,
                'description' => 'Dampak terhadap sistem TI',
                'order_index' => 5,
                'is_active' => true,
            ],

            // Level Kemungkinan (Possibility)
            [
                'name' => 'Sangat Jarang',
                'type' => 'level_possibility',
                'value' => 1,
                'description' => 'Kemungkinan terjadi < 10%',
                'order_index' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Jarang',
                'type' => 'level_possibility',
                'value' => 2,
                'description' => 'Kemungkinan terjadi 10-30%',
                'order_index' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Mungkin',
                'type' => 'level_possibility',
                'value' => 3,
                'description' => 'Kemungkinan terjadi 30-50%',
                'order_index' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Sering',
                'type' => 'level_possibility',
                'value' => 4,
                'description' => 'Kemungkinan terjadi 50-70%',
                'order_index' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Sangat Sering',
                'type' => 'level_possibility',
                'value' => 5,
                'description' => 'Kemungkinan terjadi > 70%',
                'order_index' => 5,
                'is_active' => true,
            ],

            // Level Dampak (Impact)
            [
                'name' => 'Sangat Rendah',
                'type' => 'level_impact',
                'value' => 1,
                'description' => 'Dampak minimal, tidak signifikan',
                'order_index' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Rendah',
                'type' => 'level_impact',
                'value' => 2,
                'description' => 'Dampak kecil, dapat ditangani dengan mudah',
                'order_index' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Sedang',
                'type' => 'level_impact',
                'value' => 3,
                'description' => 'Dampak moderat, memerlukan perhatian',
                'order_index' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Tinggi',
                'type' => 'level_impact',
                'value' => 4,
                'description' => 'Dampak besar, memerlukan tindakan segera',
                'order_index' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Sangat Tinggi',
                'type' => 'level_impact',
                'value' => 5,
                'description' => 'Dampak sangat besar, kritis',
                'order_index' => 5,
                'is_active' => true,
            ],

            // Sasaran SPBE
            [
                'name' => 'Tata Kelola SPBE',
                'type' => 'sasaran_spbe',
                'value' => 1,
                'sasaran_spbe_text' => 'Meningkatkan tata kelola sistem pemerintahan berbasis elektronik',
                'order_index' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Manajemen SPBE',
                'type' => 'sasaran_spbe',
                'value' => 2,
                'sasaran_spbe_text' => 'Meningkatkan manajemen SPBE yang efektif dan efisien',
                'order_index' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Layanan SPBE',
                'type' => 'sasaran_spbe',
                'value' => 3,
                'sasaran_spbe_text' => 'Meningkatkan kualitas layanan publik berbasis elektronik',
                'order_index' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Infrastruktur SPBE',
                'type' => 'sasaran_spbe',
                'value' => 4,
                'sasaran_spbe_text' => 'Mewujudkan infrastruktur SPBE yang handal dan aman',
                'order_index' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('risk_settings')->insert(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
