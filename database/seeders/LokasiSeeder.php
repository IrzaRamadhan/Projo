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
            [
                'nama' => 'Lantai 1 - Ruang Utama',
                'alamat' => 'Gedung A, Lantai 1, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200000',
                'longitude' => '106.816666'
            ],
            [
                'nama' => 'Lantai 1 - Ruang Rapat',
                'alamat' => 'Gedung A, Lantai 1, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200100',
                'longitude' => '106.816700'
            ],
            [
                'nama' => 'Lantai 1 - Ruang Arsip',
                'alamat' => 'Gedung A, Lantai 1, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200200',
                'longitude' => '106.816800'
            ],
            [
                'nama' => 'Lantai 2 - Ruang Direktur',
                'alamat' => 'Gedung A, Lantai 2, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200300',
                'longitude' => '106.816900'
            ],
            [
                'nama' => 'Lantai 2 - Ruang Manager',
                'alamat' => 'Gedung A, Lantai 2, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200400',
                'longitude' => '106.817000'
            ],
            [
                'nama' => 'Lantai 2 - Ruang IT',
                'alamat' => 'Gedung A, Lantai 2, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200500',
                'longitude' => '106.817100'
            ],
            [
                'nama' => 'Lantai 2 - Ruang Keuangan',
                'alamat' => 'Gedung A, Lantai 2, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200600',
                'longitude' => '106.817200'
            ],
            [
                'nama' => 'Lantai 3 - Ruang Operasional',
                'alamat' => 'Gedung A, Lantai 3, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200700',
                'longitude' => '106.817300'
            ],
            [
                'nama' => 'Lantai 3 - Ruang HRD',
                'alamat' => 'Gedung A, Lantai 3, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200800',
                'longitude' => '106.817400'
            ],
            [
                'nama' => 'Lantai 3 - Ruang Training',
                'alamat' => 'Gedung A, Lantai 3, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.200900',
                'longitude' => '106.817500'
            ],
            [
                'nama' => 'Gudang A',
                'alamat' => 'Gedung B, Jl. Sudirman No. 125, Jakarta Pusat',
                'latitude' => '-6.201000',
                'longitude' => '106.817600'
            ],
            [
                'nama' => 'Gudang B',
                'alamat' => 'Gedung B, Jl. Sudirman No. 125, Jakarta Pusat',
                'latitude' => '-6.201100',
                'longitude' => '106.817700'
            ],
            [
                'nama' => 'Area Parkir',
                'alamat' => 'Basement Gedung A, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.201200',
                'longitude' => '106.817800'
            ],
            [
                'nama' => 'Kantin',
                'alamat' => 'Gedung C, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.201300',
                'longitude' => '106.817900'
            ],
            [
                'nama' => 'Mushola',
                'alamat' => 'Gedung C, Lantai 1, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.201400',
                'longitude' => '106.818000'
            ],
            [
                'nama' => 'Ruang Server',
                'alamat' => 'Gedung A, Basement, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.201500',
                'longitude' => '106.818100'
            ],
            [
                'nama' => 'Basement',
                'alamat' => 'Gedung A, Basement, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.201600',
                'longitude' => '106.818200'
            ],
            [
                'nama' => 'Rooftop',
                'alamat' => 'Gedung A, Rooftop, Jl. Sudirman No. 123, Jakarta Pusat',
                'latitude' => '-6.201700',
                'longitude' => '106.818300'
            ],
        ];

        foreach ($lokasis as $lokasi) {
            Lokasi::create($lokasi);
        }
    }
}
