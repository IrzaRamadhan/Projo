<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaDampakRisikoSeeder extends Seeder
{
    public function run(): void
    {
        $areaDampakRisiko = [
            [
                'nama' => 'Layanan Publik',
                'deskripsi' => 'Dampak terhadap kualitas layanan publik',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Keuangan',
                'deskripsi' => 'Dampak finansial/keuangan',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Reputasi',
                'deskripsi' => 'Dampak terhadap reputasi organisasi',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Operasional',
                'deskripsi' => 'Dampak terhadap operasional',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Teknologi Informasi',
                'deskripsi' => 'Dampak terhadap sistem TI',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('area_dampak_risiko')->insert($areaDampakRisiko);
    }
}
