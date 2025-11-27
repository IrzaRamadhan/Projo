<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelDampakRisikoSeeder extends Seeder
{
    public function run(): void
    {
        $levelDampakRisiko = [
            ['nama' => 'Sangat Rendah', 'deskripsi' => 'Dampak sangat kecil', 'nilai' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Rendah', 'deskripsi' => 'Dampak kecil', 'nilai' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Sedang', 'deskripsi' => 'Dampak moderat', 'nilai' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Tinggi', 'deskripsi' => 'Dampak besar', 'nilai' => 4, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Sangat Tinggi', 'deskripsi' => 'Dampak sangat besar', 'nilai' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('level_dampak_risiko')->insert($levelDampakRisiko);
    }
}
