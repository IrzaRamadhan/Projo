<?php

namespace Database\Seeders;

use App\Models\UnitKerja;
use Illuminate\Database\Seeder;

class UnitKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            1 => [
                'Bidang Kesehatan Masyarakat',
                'Bidang Pencegahan dan Pengendalian Penyakit',
                'Bidang Pelayanan Kesehatan',
                'Bidang Sumber Daya Kesehatan',
            ],
            2 => [
                'Bidang Lalu Lintas & Keselamatan',
                'Bidang Angkutan Darat/Umum',
                'Bidang Perhubungan Laut & Udara',
                'Bidang Sarana & Prasarana Perhubungan',
            ],
            3 => [
                'Bidang PAUD & Dikmas',
                'Bidang Pembinaan SD',
                'Bidang Pembinaan SMP',
                'Bidang Kebudayaan / GTK',
            ],
            4 => [
                'Bidang Bina Marga (Jalan & Jembatan)',
                'Bidang Sumber Daya Air',
                'Bidang Cipta Karya / Permukiman',
                'Bidang Tata Ruang',
                'Bidang Jasa Konstruksi',
            ],
            5 => [
                'Bidang Pemberdayaan Sosial',
                'Bidang Rehabilitasi & Perlindungan Sosial',
                'Bidang Penanganan Fakir Miskin',
                'Bidang Jaminan Sosial',
            ],
            6 => [
                'Bidang Tata Lingkungan',
                'Bidang Pengendalian Pencemaran & Kerusakan',
                'Bidang Pengelolaan Sampah & Limbah B3',
                'Bidang Penataan & Pengawasan Lingkungan',
            ],
            7 => [
                'Bidang Komunikasi Publik',
                'Bidang Aplikasi Informatika / e-Government',
                'Bidang Infrastruktur TIK',
                'Bidang Persandian',
                'Bidang Statistik & Data',
            ],
            8 => [
                'Bidang Pemasaran & Atraksi',
                'Bidang Industri Pariwisata',
                'Bidang Ekonomi Kreatif',
                'Bidang Pengembangan Destinasi & Data Informasi',
            ],
            9 => [
                'Bidang Perencanaan & Pengembangan Investasi',
                'Bidang Promosi & Kerja Sama Penanaman Modal',
                'Bidang Pelayanan Perizinan / Non-Perizinan',
                'Bidang Pengawasan & Pengaduan Layanan',
            ],
            10 => [
                'Bidang Penempatan Tenaga Kerja & Transmigrasi',
                'Bidang Pelatihan & Produktivitas',
                'Bidang Hubungan Industrial & Pengawasan Ketenagakerjaan',
            ],
            11 => [
                'Bidang Tanaman Pangan & Hortikultura',
                'Bidang Peternakan',
                'Bidang Sarana & Prasarana Pertanian',
                'Bidang Penyuluhan Pertanian',
            ],
            12 => [
                'Bidang Perindustrian',
                'Bidang Perdagangan Dalam Negeri',
                'Bidang Pengembangan Ekspor & Perlindungan Konsumen',
                'Bidang Sarana Distribusi & Logistik',
            ],
            13 => [
                'Bidang Pelayanan Pendaftaran Penduduk',
                'Bidang Pencatatan Sipil',
                'Bidang Pengelolaan Informasi Administrasi Kependudukan',
            ],
            14 => [
                'Bidang Ketersediaan & Distribusi Pangan',
                'Bidang Konsumsi & Keamanan Pangan',
                'Bidang Cadangan Pangan & Kerawanan Pangan',
            ],
            15 => [
                'Bidang Kepemudaan',
                'Bidang Keolahragaan',
                'Bidang Peningkatan Prestasi & Sarana Olahraga',
            ],
            16 => [
                'Bidang Perumahan',
                'Bidang Kawasan Permukiman',
                'Bidang Prasarana & Sarana Dasar Permukiman',
            ],
            17 => [
                'Bidang Pengembangan Perpustakaan',
                'Bidang Pembinaan & Pelestarian Arsip',
                'Bidang Layanan dan Otomasi Informasi',
            ],
            18 => [
                'Bidang Kualitas Hidup Perempuan',
                'Bidang Perlindungan Anak',
                'Bidang Pemberdayaan Masyarakat & Gender',
            ],
            19 => [
                'Bidang Pengadaan Tanah & Penatagunaan',
                'Bidang Pengendalian Pemanfaatan Ruang',
                'Bidang Pemetaan & Informasi Pertanahan',
            ],
            20 => [
                'Bidang Kepemudaan',
                'Bidang Keolahragaan',
                'Bidang Pengembangan Pariwisata',
                'Bidang Ekonomi Kreatif',
            ],
        ];

        foreach ($data as $dinasId => $units) {
            foreach ($units as $unitName) {
                UnitKerja::updateOrCreate([
                    'name' => $unitName,
                    'dinas_id' => $dinasId,
                ]);
            }
        }
    }
}
