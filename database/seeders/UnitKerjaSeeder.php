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
        $unitKerjas = [
            // Dinas Kesehatan (ID: 1)
            ['dinas_id' => 1, 'nama' => 'Sekretariat Dinas Kesehatan'],
            ['dinas_id' => 1, 'nama' => 'Bidang Kesehatan Masyarakat'],
            ['dinas_id' => 1, 'nama' => 'Bidang Pelayanan Kesehatan'],
            ['dinas_id' => 1, 'nama' => 'Bidang Pencegahan dan Pengendalian Penyakit'],
            ['dinas_id' => 1, 'nama' => 'Bidang Sumber Daya Kesehatan'],
            
            // Dinas Perhubungan (ID: 2)
            ['dinas_id' => 2, 'nama' => 'Sekretariat Dinas Perhubungan'],
            ['dinas_id' => 2, 'nama' => 'Bidang Lalu Lintas dan Angkutan Jalan'],
            ['dinas_id' => 2, 'nama' => 'Bidang Sarana dan Prasarana'],
            ['dinas_id' => 2, 'nama' => 'Bidang Pengujian Kendaraan'],
            
            // Dinas Pendidikan (ID: 3)
            ['dinas_id' => 3, 'nama' => 'Sekretariat Dinas Pendidikan'],
            ['dinas_id' => 3, 'nama' => 'Bidang Pendidikan Dasar'],
            ['dinas_id' => 3, 'nama' => 'Bidang Pendidikan Menengah'],
            ['dinas_id' => 3, 'nama' => 'Bidang Pendidik dan Tenaga Kependidikan'],
            ['dinas_id' => 3, 'nama' => 'Bidang Kebudayaan'],
            
            // Dinas Lingkungan Hidup (ID: 4)
            ['dinas_id' => 4, 'nama' => 'Sekretariat Dinas Lingkungan Hidup'],
            ['dinas_id' => 4, 'nama' => 'Bidang Tata Lingkungan'],
            ['dinas_id' => 4, 'nama' => 'Bidang Pengendalian Pencemaran'],
            ['dinas_id' => 4, 'nama' => 'Bidang Pengelolaan Sampah'],
            
            // Dinas Pekerjaan Umum & Penataan Ruang (ID: 5)
            ['dinas_id' => 5, 'nama' => 'Sekretariat Dinas PU & PR'],
            ['dinas_id' => 5, 'nama' => 'Bidang Bina Marga'],
            ['dinas_id' => 5, 'nama' => 'Bidang Cipta Karya'],
            ['dinas_id' => 5, 'nama' => 'Bidang Sumber Daya Air'],
            ['dinas_id' => 5, 'nama' => 'Bidang Penataan Ruang'],
            
            // Dinas Sosial (ID: 6)
            ['dinas_id' => 6, 'nama' => 'Sekretariat Dinas Sosial'],
            ['dinas_id' => 6, 'nama' => 'Bidang Rehabilitasi Sosial'],
            ['dinas_id' => 6, 'nama' => 'Bidang Perlindungan dan Jaminan Sosial'],
            ['dinas_id' => 6, 'nama' => 'Bidang Penanganan Fakir Miskin'],
            
            // Dinas Komunikasi dan Informatika (ID: 7)
            ['dinas_id' => 7, 'nama' => 'Sekretariat Diskominfo'],
            ['dinas_id' => 7, 'nama' => 'Bidang Infrastruktur TI'],
            ['dinas_id' => 7, 'nama' => 'Bidang Aplikasi dan Layanan'],
            ['dinas_id' => 7, 'nama' => 'Bidang Keamanan Informasi'],
            ['dinas_id' => 7, 'nama' => 'Bidang Smart City'],
            ['dinas_id' => 7, 'nama' => 'Bidang Statistik dan Persandian'],
        ];

        foreach ($unitKerjas as $unitKerja) {
            DB::table('unit_kerja')->insert([
                'dinas_id' => $unitKerja['dinas_id'],
                'nama' => $unitKerja['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
