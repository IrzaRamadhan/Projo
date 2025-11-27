<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriRisikoSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriRisiko = [
            [
                'nama' => 'Risiko Operasional',
                'deskripsi' => 'Risiko yang berkaitan dengan operasional sehari-hari',
                'selera_positif' => 5,
                'selera_negatif' => 8,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Risiko Strategis',
                'deskripsi' => 'Risiko yang berdampak pada pencapaian tujuan strategis',
                'selera_positif' => 8,
                'selera_negatif' => 8,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Risiko Kepatuhan',
                'deskripsi' => 'Risiko terkait ketidakpatuhan terhadap regulasi',
                'selera_positif' => 3,
                'selera_negatif' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Risiko Keuangan',
                'deskripsi' => 'Risiko yang berdampak pada keuangan',
                'selera_positif' => 6,
                'selera_negatif' => 6,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('kategori_risiko')->insert($kategoriRisiko);
    }
}
