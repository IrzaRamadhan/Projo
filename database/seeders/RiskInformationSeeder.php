<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PeraturanRisiko;
use App\Models\RiskStakeholder;

class RiskInformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Peraturan Risiko
        $peraturan = [
            [
                'nama_peraturan' => 'PermenPANRB No. 5 Tahun 2020',
                'amanat' => 'Peraturan tentang Manajemen Risiko di Lingkungan Instansi Pemerintah yang mengatur penetapan konteks, identifikasi, analisis, evaluasi, dan penanganan risiko dalam rangka pencapaian sasaran organisasi.',
            ],
            [
                'nama_peraturan' => 'Perpres No. 95 Tahun 2018',
                'amanat' => 'Peraturan tentang Sistem Pemerintahan Berbasis Elektronik (SPBE) yang mengamanatkan penerapan manajemen risiko SPBE untuk memastikan keamanan, keandalan, dan keberlangsungan layanan elektronik pemerintah.',
            ],
            [
                'nama_peraturan' => 'PP No. 82 Tahun 2012',
                'amanat' => 'Peraturan tentang Penyelenggaraan Sistem dan Transaksi Elektronik yang mengatur aspek keamanan informasi dan pengelolaan risiko dalam sistem elektronik.',
            ],
            [
                'nama_peraturan' => 'ISO 31000:2018',
                'amanat' => 'Standar internasional tentang manajemen risiko yang memberikan prinsip, kerangka kerja, dan proses manajemen risiko yang dapat diterapkan oleh organisasi dari berbagai jenis dan ukuran.',
            ],
        ];

        foreach ($peraturan as $item) {
            PeraturanRisiko::firstOrCreate(
                ['nama_peraturan' => $item['nama_peraturan']],
                $item
            );
        }

        // Seed Risk Stakeholders
        $stakeholders = [
            [
                'nama' => 'Kepala Dinas Komunikasi dan Informatika',
                'jabatan' => 'Kepala Dinas',
                'unit_organisasi' => 'Diskominfo',
                'peran' => RiskStakeholder::PERAN_PEMILIK_RISIKO,
                'tanggung_jawab' => 'Bertanggung jawab penuh atas implementasi manajemen risiko SPBE di tingkat kota/kabupaten',
                'is_active' => true,
            ],
            [
                'nama' => 'Koordinator Manajemen Risiko SPBE',
                'jabatan' => 'Kabid Aplikasi dan Tata Kelola',
                'unit_organisasi' => 'Diskominfo',
                'peran' => RiskStakeholder::PERAN_KOORDINATOR,
                'tanggung_jawab' => 'Mengkoordinasikan proses identifikasi, analisis, evaluasi, dan penanganan risiko SPBE',
                'is_active' => true,
            ],
            [
                'nama' => 'Tim Manajemen Risiko OPD',
                'jabatan' => 'Koordinator Risiko OPD',
                'unit_organisasi' => 'Seluruh OPD',
                'peran' => RiskStakeholder::PERAN_PELAKSANA,
                'tanggung_jawab' => 'Melaksanakan penilaian risiko dan pelaporan risiko di tingkat OPD masing-masing',
                'is_active' => true,
            ],
            [
                'nama' => 'Inspektorat Daerah',
                'jabatan' => 'Auditor Internal',
                'unit_organisasi' => 'Inspektorat',
                'peran' => RiskStakeholder::PERAN_PENGAWAS,
                'tanggung_jawab' => 'Melakukan audit dan pengawasan terhadap implementasi manajemen risiko SPBE',
                'is_active' => true,
            ],
            [
                'nama' => 'Konsultan Manajemen Risiko',
                'jabatan' => 'Konsultan Eksternal',
                'unit_organisasi' => 'Eksternal',
                'peran' => RiskStakeholder::PERAN_KONSULTAN,
                'tanggung_jawab' => 'Memberikan asistensi dan konsultasi dalam pengembangan framework manajemen risiko SPBE',
                'is_active' => true,
            ],
        ];

        foreach ($stakeholders as $stakeholder) {
            RiskStakeholder::firstOrCreate(
                ['nama' => $stakeholder['nama']],
                $stakeholder
            );
        }
    }
}
