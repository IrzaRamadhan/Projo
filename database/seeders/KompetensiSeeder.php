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
            ['nama' => 'Administrasi Jaringan'],
            ['nama' => 'Keamanan Siber'],
            ['nama' => 'Administrasi Server'],
            ['nama' => 'Pemrograman Web'],
            ['nama' => 'Pemrograman Mobile'],
            ['nama' => 'Database Administration'],
            ['nama' => 'DevOps'],
            ['nama' => 'Cloud Computing'],
            ['nama' => 'Data Analytics'],
            ['nama' => 'UI/UX Design'],
            
            // Kompetensi Manajerial
            ['nama' => 'Manajemen Proyek'],
            ['nama' => 'Kepemimpinan'],
            ['nama' => 'Manajemen Risiko'],
            ['nama' => 'Perencanaan Strategis'],
            
            // Kompetensi Administrasi
            ['nama' => 'Administrasi Perkantoran'],
            ['nama' => 'Pengelolaan Arsip'],
            ['nama' => 'Pelayanan Publik'],
            
            // Kompetensi Soft Skills
            ['nama' => 'Komunikasi'],
            ['nama' => 'Kerja Sama Tim'],
            ['nama' => 'Pemecahan Masalah'],
            
            // Kompetensi Khusus Pemerintahan
            ['nama' => 'Tata Kelola Pemerintahan'],
            ['nama' => 'Kebijakan Publik'],
            ['nama' => 'Smart City'],
            ['nama' => 'E-Government'],
            
            // Kompetensi Lainnya
            ['nama' => 'Bahasa Inggris'],
            ['nama' => 'Microsoft Office'],
            ['nama' => 'Presentasi'],
            ['nama' => 'Pelatihan dan Pengembangan'],
        ];

        $timestamp = Carbon::now();
        
        foreach ($kompetensis as &$kompetensi) {
            $kompetensi['created_at'] = $timestamp;
            $kompetensi['updated_at'] = $timestamp;
        }

        DB::table('kompetensi')->insert($kompetensis);
    }
}
