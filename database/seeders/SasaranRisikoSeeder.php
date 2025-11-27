<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SasaranRisikoSeeder extends Seeder
{
    public function run(): void
    {
        $sasaranRisiko = [
            [
                'nama' => 'Ketersediaan Layanan',
                'deskripsi' => 'Memastikan layanan selalu tersedia',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Keamanan Data',
                'deskripsi' => 'Menjaga keamanan dan integritas data',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('sasaran_risiko')->insert($sasaranRisiko);
    }
}
