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
            // Gedung Utama
            [
                'nama' => 'Gedung Utama Lantai 1 - Lobby & Front Office',
                'latitude' => '-6.200000',
                'longitude' => '106.816666'
            ],
            [
                'nama' => 'Gedung Utama Lantai 2 - Ruang Kerja Sekretariat',
                'latitude' => '-6.200100',
                'longitude' => '106.816700'
            ],
            [
                'nama' => 'Gedung Utama Lantai 3 - Ruang Kepala Dinas',
                'latitude' => '-6.200200',
                'longitude' => '106.816800'
            ],
            [
                'nama' => 'Gedung Utama Lantai 4 - Bidang Infrastruktur TI',
                'latitude' => '-6.200250',
                'longitude' => '106.816850'
            ],
            [
                'nama' => 'Gedung Utama Lantai 5 - Bidang Aplikasi',
                'latitude' => '-6.200300',
                'longitude' => '106.816900'
            ],
            
            // Gedung B - Teknologi
            [
                'nama' => 'Gedung B - Ruang Server Utama',
                'latitude' => '-6.200400',
                'longitude' => '106.817000'
            ],
            [
                'nama' => 'Gedung B - Ruang Network Operations Center (NOC)',
                'latitude' => '-6.200450',
                'longitude' => '106.817050'
            ],
            [
                'nama' => 'Gedung B - Ruang Data Center',
                'latitude' => '-6.200500',
                'longitude' => '106.817100'
            ],
            [
                'nama' => 'Gedung B - Ruang Disaster Recovery Center',
                'latitude' => '-6.200550',
                'longitude' => '106.817150'
            ],
            [
                'nama' => 'Gedung B - Ruang Keamanan Siber',
                'latitude' => '-6.200600',
                'longitude' => '106.817200'
            ],
            
            // Gedung C - Layanan
            [
                'nama' => 'Gedung C - Ruang Customer Service',
                'latitude' => '-6.200650',
                'longitude' => '106.817250'
            ],
            [
                'nama' => 'Gedung C - Ruang Pelatihan',
                'latitude' => '-6.200700',
                'longitude' => '106.817300'
            ],
            [
                'nama' => 'Gedung C - Ruang Meeting',
                'latitude' => '-6.200750',
                'longitude' => '106.817350'
            ],
            
            // Lokasi Eksternal
            [
                'nama' => 'Kantor Cabang Jakarta Selatan',
                'latitude' => '-6.261493',
                'longitude' => '106.810600'
            ],
            [
                'nama' => 'Kantor Cabang Jakarta Barat',
                'latitude' => '-6.168270',
                'longitude' => '106.759370'
            ],
            [
                'nama' => 'Kantor Cabang Jakarta Timur',
                'latitude' => '-6.225014',
                'longitude' => '106.900447'
            ],
            [
                'nama' => 'Kantor Cabang Jakarta Utara',
                'latitude' => '-6.138414',
                'longitude' => '106.863956'
            ],
            
            // Fasilitas Khusus
            [
                'nama' => 'Gudang Penyimpanan Aset',
                'latitude' => '-6.200800',
                'longitude' => '106.817400'
            ],
            [
                'nama' => 'Workshop & Maintenance',
                'latitude' => '-6.200850',
                'longitude' => '106.817450'
            ],
            [
                'nama' => 'Ruang Arsip',
                'latitude' => '-6.200900',
                'longitude' => '106.817500'
            ],
        ];

        foreach ($lokasis as $lokasi) {
            Lokasi::create($lokasi);
        }
    }
}
