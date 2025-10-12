<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasis = [
            ['nama' => 'Lantai 1 - Ruang Utama'],
            ['nama' => 'Lantai 1 - Ruang Rapat'],
            ['nama' => 'Lantai 1 - Ruang Arsip'],
            ['nama' => 'Lantai 2 - Ruang Direktur'],
            ['nama' => 'Lantai 2 - Ruang Manager'],
            ['nama' => 'Lantai 2 - Ruang IT'],
            ['nama' => 'Lantai 2 - Ruang Keuangan'],
            ['nama' => 'Lantai 3 - Ruang Operasional'],
            ['nama' => 'Lantai 3 - Ruang HRD'],
            ['nama' => 'Lantai 3 - Ruang Training'],
            ['nama' => 'Gudang A'],
            ['nama' => 'Gudang B'],
            ['nama' => 'Area Parkir'],
            ['nama' => 'Kantin'],
            ['nama' => 'Mushola'],
            ['nama' => 'Ruang Server'],
            ['nama' => 'Basement'],
            ['nama' => 'Rooftop'],
        ];

        foreach ($lokasis as $lokasi) {
            Lokasi::create($lokasi);
        }
    }
}
