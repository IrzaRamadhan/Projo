<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RisikoMatrixSeeder extends Seeder
{
    public function run(): void
    {
        $risikoMatrix = [];
        
        // Generate matrix 5x5
        for ($kemungkinan = 1; $kemungkinan <= 5; $kemungkinan++) {
            for ($dampak = 1; $dampak <= 5; $dampak++) {
                $besaran = $kemungkinan * $dampak;
                
                // Klasifikasi berdasarkan besaran
                if ($besaran <= 5) {
                    $klasifikasi = 'Rendah';
                } elseif ($besaran <= 12) {
                    $klasifikasi = 'Sedang';
                } elseif ($besaran <= 20) {
                    $klasifikasi = 'Tinggi';
                } else {
                    $klasifikasi = 'Sangat Tinggi';
                }
                
                $risikoMatrix[] = [
                    'level_kemungkinan_id' => $kemungkinan,
                    'level_dampak_id' => $dampak,
                    'besaran' => $besaran,
                    'klasifikasi' => $klasifikasi,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('risiko_matrix')->insert($risikoMatrix);
    }
}
