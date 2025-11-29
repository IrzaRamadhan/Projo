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
                'longitude' => '106.816666',
                'alamat' => 'Jl. Jend. Sudirman No.1, Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung Utama Lantai 2 - Ruang Kerja Sekretariat',
                'latitude' => '-6.200100',
                'longitude' => '106.816700',
                'alamat' => 'Jl. Jend. Sudirman No.1, Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung Utama Lantai 3 - Ruang Kepala Dinas',
                'latitude' => '-6.200200',
                'longitude' => '106.816800',
                'alamat' => 'Jl. Jend. Sudirman No.1, Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung Utama Lantai 4 - Bidang Infrastruktur TI',
                'latitude' => '-6.200250',
                'longitude' => '106.816850',
                'alamat' => 'Jl. Jend. Sudirman No.1, Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung Utama Lantai 5 - Bidang Aplikasi',
                'latitude' => '-6.200300',
                'longitude' => '106.816900',
                'alamat' => 'Jl. Jend. Sudirman No.1, Jakarta Selatan, DKI Jakarta, Indonesia'
            ],

            // Gedung B - Teknologi
            [
                'nama' => 'Gedung B - Ruang Server Utama',
                'latitude' => '-6.200400',
                'longitude' => '106.817000',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Gedung B), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung B - Ruang Network Operations Center (NOC)',
                'latitude' => '-6.200450',
                'longitude' => '106.817050',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Gedung B), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung B - Ruang Data Center',
                'latitude' => '-6.200500',
                'longitude' => '106.817100',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Gedung B), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung B - Ruang Disaster Recovery Center',
                'latitude' => '-6.200550',
                'longitude' => '106.817150',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Gedung B), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung B - Ruang Keamanan Siber',
                'latitude' => '-6.200600',
                'longitude' => '106.817200',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Gedung B), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],

            // Gedung C - Layanan
            [
                'nama' => 'Gedung C - Ruang Customer Service',
                'latitude' => '-6.200650',
                'longitude' => '106.817250',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Gedung C), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung C - Ruang Pelatihan',
                'latitude' => '-6.200700',
                'longitude' => '106.817300',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Gedung C), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Gedung C - Ruang Meeting',
                'latitude' => '-6.200750',
                'longitude' => '106.817350',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Gedung C), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],

            // Lokasi Eksternal
            [
                'nama' => 'Kantor Cabang Jakarta Selatan',
                'latitude' => '-6.261493',
                'longitude' => '106.810600',
                'alamat' => 'Jl. TB Simatupang No.88, Cilandak, Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Kantor Cabang Jakarta Barat',
                'latitude' => '-6.168270',
                'longitude' => '106.759370',
                'alamat' => 'Jl. Panjang No.45, Kebon Jeruk, Jakarta Barat, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Kantor Cabang Jakarta Timur',
                'latitude' => '-6.225014',
                'longitude' => '106.900447',
                'alamat' => 'Jl. Raya Bekasi KM.18, Cakung, Jakarta Timur, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Kantor Cabang Jakarta Utara',
                'latitude' => '-6.138414',
                'longitude' => '106.863956',
                'alamat' => 'Jl. Pluit Raya No.20, Penjaringan, Jakarta Utara, DKI Jakarta, Indonesia'
            ],

            // Fasilitas Khusus
            [
                'nama' => 'Gudang Penyimpanan Aset',
                'latitude' => '-6.200800',
                'longitude' => '106.817400',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Area Belakang), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Workshop & Maintenance',
                'latitude' => '-6.200850',
                'longitude' => '106.817450',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Area Belakang), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
            [
                'nama' => 'Ruang Arsip',
                'latitude' => '-6.200900',
                'longitude' => '106.817500',
                'alamat' => 'Jl. Jend. Sudirman No.1 (Basement), Jakarta Selatan, DKI Jakarta, Indonesia'
            ],
        ];

        foreach ($lokasis as $lokasi) {
            Lokasi::create($lokasi);
        }
    }
}
