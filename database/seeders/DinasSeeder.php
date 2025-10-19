<?php

namespace Database\Seeders;

use App\Models\Dinas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DinasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data dinas yang Anda berikan
        $dinasData = [
            'Dinas Kesehatan',
            'Dinas Perhubungan',
            'Dinas Pendidikan / Pendidikan & Kebudayaan',
            'Dinas Pekerjaan Umum & Penataan Ruang (PUPR)',
            'Dinas Sosial',
            'Dinas Lingkungan Hidup (DLH)',
            'Dinas Komunikasi dan Informatika (Kominfo)',
            'Dinas Pariwisata / Pariwisata & Ekonomi Kreatif',
            'Dinas Penanaman Modal & Pelayanan Terpadu Satu Pintu (DPMPTSP)',
            'Dinas Tenaga Kerja (Disnaker)',
            'Dinas Pertanian',
            'Dinas Perindustrian & Perdagangan (Disperindag)',
            'Dinas Kependudukan dan Pencatatan Sipil (Disdukcapil)',
            'Dinas Ketahanan Pangan',
            'Dinas Pemuda dan Olahraga (Dispora)',
            'Dinas Perumahan dan Kawasan Permukiman (Perkim)',
            'Dinas Perpustakaan dan Kearsipan (Dispusip)',
            'Dinas Pemberdayaan Perempuan & Perlindungan Anak (DP3A)',
            'Dinas Pertanahan / Tata Ruang',
            'Dinas Kepemudaan, Olahraga, dan Pariwisata (Gabungan)',
        ];

        // Hapus data yang sudah ada untuk menghindari duplikasi saat seeding berulang
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('dinas')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Siapkan array data untuk dimasukkan
        $insertData = [];
        foreach ($dinasData as $name) {
            $insertData[] = [
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Masukkan data ke database
        Dinas::insert($insertData);
    }
}