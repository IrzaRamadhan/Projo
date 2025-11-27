<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelKemungkinanRisikoSeeder extends Seeder
{
    public function run(): void
    {
        $levelKemungkinanRisiko = [
            ['nama' => 'Sangat Jarang', 'deskripsi' => 'Kemungkinan sangat kecil terjadi', 'nilai' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Jarang', 'deskripsi' => 'Kemungkinan kecil terjadi', 'nilai' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Kadang-kadang', 'deskripsi' => 'Kemungkinan sedang terjadi', 'nilai' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Sering', 'deskripsi' => 'Kemungkinan besar terjadi', 'nilai' => 4, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Sangat Sering', 'deskripsi' => 'Kemungkinan sangat besar terjadi', 'nilai' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('level_kemungkinan_risiko')->insert($levelKemungkinanRisiko);
    }
}
