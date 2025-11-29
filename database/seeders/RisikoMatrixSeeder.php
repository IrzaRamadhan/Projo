<?php

namespace Database\Seeders;

use App\Models\RisikoMatrix;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RisikoMatrixSeeder extends Seeder
{
    public function run(): void
    {
        // $risikoMatrix = [];

        // // Generate matrix 5x5
        // for ($kemungkinan = 1; $kemungkinan <= 5; $kemungkinan++) {
        //     for ($dampak = 1; $dampak <= 5; $dampak++) {
        //         $besaran = $kemungkinan * $dampak;

        //         // Klasifikasi berdasarkan besaran
        //         if ($besaran <= 5) {
        //             $klasifikasi = 'Rendah';
        //         } elseif ($besaran <= 12) {
        //             $klasifikasi = 'Sedang';
        //         } elseif ($besaran <= 20) {
        //             $klasifikasi = 'Tinggi';
        //         } else {
        //             $klasifikasi = 'Sangat Tinggi';
        //         }

        //         $risikoMatrix[] = [
        //             'level_kemungkinan_id' => $kemungkinan,
        //             'level_dampak_id' => $dampak,
        //             'besaran' => $besaran,
        //             'klasifikasi' => $klasifikasi,
        //             'created_at' => now(),
        //             'updated_at' => now(),
        //         ];
        //     }
        // }

        // DB::table('risiko_matrix')->insert($risikoMatrix);

        // Seed Risk Matrix (5x5) - Sesuai dengan matriks standar
        for ($possibility = 1; $possibility <= 5; $possibility++) {
            for ($impact = 1; $impact <= 5; $impact++) {
                $besaran = RisikoMatrix::getBesaranRisiko($possibility, $impact);

                RisikoMatrix::firstOrCreate(
                    [
                        'level_kemungkinan_id' => $possibility,
                        'level_dampak_id' => $impact,
                    ],
                    [
                        'besaran' => $besaran,
                        'klasifikasi' => RisikoMatrix::getKlasifikasi($besaran),
                        // 'color_code' => RiskMatrixConfig::getColorCode($besaran),
                    ]
                );
            }
        }
    }
}
