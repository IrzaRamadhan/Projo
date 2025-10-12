<?php

namespace Database\Seeders;

use App\Models\SubKategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubKategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subKategoris = [
            ['nama' => 'Server'],
            ['nama' => 'Komputer Desktop'],
            ['nama' => 'Laptop'],
            ['nama' => 'Printer'],
            ['nama' => 'Monitor'],
            ['nama' => 'Keyboard'],
            ['nama' => 'Mouse'],
            ['nama' => 'Router'],
            ['nama' => 'Switch'],
            ['nama' => 'Kamera CCTV'],
            ['nama' => 'Meja Kerja'],
            ['nama' => 'Kursi Kerja'],
            ['nama' => 'Lemari'],
            ['nama' => 'AC'],
            ['nama' => 'Telepon'],
            ['nama' => 'Proyektor'],
            ['nama' => 'UPS'],
            ['nama' => 'Kendaraan Dinas'],
            ['nama' => 'Mesin Fotocopy'],
            ['nama' => 'Scanner'],
        ];

        foreach ($subKategoris as $subKategori) {
            SubKategori::create($subKategori);
        }
    }
}
