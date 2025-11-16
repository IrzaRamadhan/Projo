<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KompetensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seeder ini berisi daftar kompetensi standar untuk SDM
     */
    public function run(): void
    {
        $kompetensis = [
            // Kompetensi Teknis IT
            ['nama' => 'Administrasi Jaringan', 'deskripsi' => 'Kemampuan mengelola dan memelihara jaringan komputer'],
            ['nama' => 'Keamanan Siber', 'deskripsi' => 'Kemampuan mengamankan sistem informasi dari ancaman siber'],
            ['nama' => 'Administrasi Server', 'deskripsi' => 'Kemampuan mengelola dan memelihara server'],
            ['nama' => 'Pemrograman Web', 'deskripsi' => 'Kemampuan mengembangkan aplikasi berbasis web'],
            ['nama' => 'Pemrograman Mobile', 'deskripsi' => 'Kemampuan mengembangkan aplikasi mobile'],
            ['nama' => 'Database Administration', 'deskripsi' => 'Kemampuan mengelola database'],
            ['nama' => 'DevOps', 'deskripsi' => 'Kemampuan integrasi pengembangan dan operasional sistem'],
            ['nama' => 'Cloud Computing', 'deskripsi' => 'Kemampuan mengelola infrastruktur cloud'],
            ['nama' => 'Data Analytics', 'deskripsi' => 'Kemampuan analisis dan pengolahan data'],
            ['nama' => 'UI/UX Design', 'deskripsi' => 'Kemampuan merancang antarmuka dan pengalaman pengguna'],
            
            // Kompetensi Manajerial
            ['nama' => 'Manajemen Proyek', 'deskripsi' => 'Kemampuan mengelola proyek IT'],
            ['nama' => 'Kepemimpinan', 'deskripsi' => 'Kemampuan memimpin tim'],
            ['nama' => 'Manajemen Risiko', 'deskripsi' => 'Kemampuan mengidentifikasi dan mengelola risiko'],
            ['nama' => 'Perencanaan Strategis', 'deskripsi' => 'Kemampuan menyusun strategi organisasi'],
            
            // Kompetensi Administrasi
            ['nama' => 'Administrasi Perkantoran', 'deskripsi' => 'Kemampuan mengelola administrasi kantor'],
            ['nama' => 'Pengelolaan Arsip', 'deskripsi' => 'Kemampuan mengelola arsip dan dokumentasi'],
            ['nama' => 'Pelayanan Publik', 'deskripsi' => 'Kemampuan memberikan pelayanan kepada masyarakat'],
            
            // Kompetensi Soft Skills
            ['nama' => 'Komunikasi', 'deskripsi' => 'Kemampuan berkomunikasi efektif'],
            ['nama' => 'Kerja Sama Tim', 'deskripsi' => 'Kemampuan bekerja dalam tim'],
            ['nama' => 'Pemecahan Masalah', 'deskripsi' => 'Kemampuan mengidentifikasi dan menyelesaikan masalah'],
            
            // Kompetensi Khusus Pemerintahan
            ['nama' => 'Tata Kelola Pemerintahan', 'deskripsi' => 'Kemampuan memahami tata kelola pemerintahan'],
            ['nama' => 'Kebijakan Publik', 'deskripsi' => 'Kemampuan memahami dan mengimplementasikan kebijakan publik'],
            ['nama' => 'Smart City', 'deskripsi' => 'Kemampuan implementasi konsep kota cerdas'],
            ['nama' => 'E-Government', 'deskripsi' => 'Kemampuan implementasi pemerintahan elektronik'],
            
            // Kompetensi Lainnya
            ['nama' => 'Bahasa Inggris', 'deskripsi' => 'Kemampuan berbahasa Inggris'],
            ['nama' => 'Microsoft Office', 'deskripsi' => 'Kemampuan menggunakan aplikasi Microsoft Office'],
            ['nama' => 'Presentasi', 'deskripsi' => 'Kemampuan menyampaikan presentasi'],
            ['nama' => 'Pelatihan dan Pengembangan', 'deskripsi' => 'Kemampuan melatih dan mengembangkan SDM'],
        ];

        $timestamp = Carbon::now();
        
        foreach ($kompetensis as &$kompetensi) {
            $kompetensi['created_at'] = $timestamp;
            $kompetensi['updated_at'] = $timestamp;
        }

        DB::table('kompetensis')->insert($kompetensis);
    }
}
