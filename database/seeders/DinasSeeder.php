<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DinasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $dinas = [
            'Dinas Kesehatan',
            'Dinas Perhubungan',
            'Dinas Pendidikan',
            'Dinas Pekerjaan Umum & Penataan Ruang',
            'Dinas Sosial',
            'Dinas Lingkungan Hidup',
            'Dinas Komunikasi dan Informatika',
            'Dinas Pariwisata & Ekonomi Kreatif',
            'Dinas Penanaman Modal & Pelayanan Terpadu Satu Pintu',
            'Dinas Tenaga Kerja',
            'Dinas Pertanian',
            'Dinas Perindustrian',
            'Dinas Koperasi, UKM & Perdagangan',
            'Dinas Kependudukan dan Pencatatan Sipil',
            'Dinas Ketahanan Pangan',
            'Dinas Pemuda dan Olahraga',
            'Dinas Perumahan dan Kawasan Permukiman',
            'Dinas Perpustakaan dan Kearsipan',
            'Dinas Pemberdayaan Perempuan & Perlindungan Anak',
            'Dinas Pertanahan & Tata Ruang',
            'Dinas Koperasi, UKM, Olahraga, dan Pariwisata (Gabungan)',
        ];

        $rows = array_map(function ($nama) use ($now) {
            return ['nama' => $nama, 'created_at' => $now, 'updated_at' => $now];
        }, $dinas);

        DB::table('dinas')->insertOrIgnore($rows);
    }
}