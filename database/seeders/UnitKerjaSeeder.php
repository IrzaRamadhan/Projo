<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class UnitKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $unitKerjas = [
            // Unit Kerja untuk Dinas Kesehatan (id: 1)
            ['name' => 'Bagian Pelayanan Kesehatan', 'code' => 'DINKES-PLY', 'dinas_id' => 1],
            ['name' => 'Bagian Kesehatan Masyarakat', 'code' => 'DINKES-KMS', 'dinas_id' => 1],
            ['name' => 'Bagian Pencegahan dan Pengendalian Penyakit', 'code' => 'DINKES-P3', 'dinas_id' => 1],
            
            // Unit Kerja untuk Dinas Komunikasi dan Informatika (id: 7)
            ['name' => 'Bidang Teknologi Informasi', 'code' => 'KOMINFO-TI', 'dinas_id' => 7],
            ['name' => 'Bidang Komunikasi Publik', 'code' => 'KOMINFO-KP', 'dinas_id' => 7],
            ['name' => 'Bidang Aplikasi dan Infrastruktur', 'code' => 'KOMINFO-AI', 'dinas_id' => 7],
            
            // Unit Kerja umum (tidak terikat dinas tertentu)
            ['name' => 'Bagian Umum', 'code' => 'UMUM', 'dinas_id' => null],
            ['name' => 'Bagian Kepegawaian', 'code' => 'KEPEG', 'dinas_id' => null],
        ];

        foreach ($unitKerjas as $unitKerja) {
            DB::table('unit_kerja')->insertOrIgnore([
                'name' => $unitKerja['name'],
                'code' => $unitKerja['code'],
                'dinas_id' => $unitKerja['dinas_id'],
                'description' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
