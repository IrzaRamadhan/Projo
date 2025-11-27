<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FaqBantuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            // Kategori: Umum
            [
                'pertanyaan' => 'Apa itu Sistem Manajemen Aset?',
                'jawaban' => 'Sistem Manajemen Aset adalah aplikasi untuk mengelola dan memantau aset-aset yang dimiliki oleh organisasi, termasuk aset barang dan SDM.',
                'kategori' => 'Umum',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'pertanyaan' => 'Bagaimana cara login ke sistem?',
                'jawaban' => 'Gunakan username dan password yang telah diberikan oleh administrator. Jika lupa password, hubungi administrator untuk reset password.',
                'kategori' => 'Umum',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'pertanyaan' => 'Siapa yang dapat mengakses sistem ini?',
                'jawaban' => 'Hanya pengguna yang terdaftar dengan role tertentu (Admin, User, Verifikator, Auditor, Teknisi, dll) yang dapat mengakses sistem.',
                'kategori' => 'Umum',
                'urutan' => 3,
                'is_active' => true,
            ],
            
            // Kategori: Manajemen Aset
            [
                'pertanyaan' => 'Bagaimana cara menambahkan aset baru?',
                'jawaban' => 'Masuk ke menu Aset, klik tombol Tambah Aset, lalu isi formulir dengan lengkap termasuk kode BMD, nama aset, kategori, dan informasi lainnya.',
                'kategori' => 'Manajemen Aset',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'pertanyaan' => 'Apa perbedaan antara Asset Barang dan Asset SDM?',
                'jawaban' => 'Asset Barang adalah aset berupa barang/peralatan fisik, sedangkan Asset SDM adalah aset berupa kompetensi dan keterampilan sumber daya manusia.',
                'kategori' => 'Manajemen Aset',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengubah status aset?',
                'jawaban' => 'Status aset dapat diubah melalui menu detail aset. Pilih aset yang ingin diubah, lalu update status sesuai kondisi terkini (Aktif, Maintenance, Rusak, dll).',
                'kategori' => 'Manajemen Aset',
                'urutan' => 3,
                'is_active' => true,
            ],
            
            // Kategori: Pemeliharaan
            [
                'pertanyaan' => 'Bagaimana cara mencatat pemeliharaan aset?',
                'jawaban' => 'Pilih aset yang akan dipelihara, masuk ke menu Maintenance, lalu catat jenis pemeliharaan, tanggal, biaya, dan teknisi yang bertanggung jawab.',
                'kategori' => 'Pemeliharaan',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'pertanyaan' => 'Apa saja jenis pemeliharaan yang tersedia?',
                'jawaban' => 'Sistem mendukung berbagai jenis pemeliharaan seperti Preventive, Corrective, Predictive, dan Emergency maintenance.',
                'kategori' => 'Pemeliharaan',
                'urutan' => 2,
                'is_active' => true,
            ],
            
            // Kategori: Decommission & Disposal
            [
                'pertanyaan' => 'Apa itu proses decommission?',
                'jawaban' => 'Decommission adalah proses penghentian penggunaan aset yang sudah tidak layak pakai atau sudah habis masa manfaatnya.',
                'kategori' => 'Decommission & Disposal',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'pertanyaan' => 'Bagaimana proses disposal aset?',
                'jawaban' => 'Disposal adalah proses pemusnahan atau penjualan aset yang sudah di-decommission. Proses ini memerlukan persetujuan dari pejabat berwenang.',
                'kategori' => 'Decommission & Disposal',
                'urutan' => 2,
                'is_active' => true,
            ],
            
            // Kategori: Manajemen Risiko
            [
                'pertanyaan' => 'Apa itu manajemen risiko SPBE?',
                'jawaban' => 'Manajemen Risiko SPBE adalah proses identifikasi, analisis, dan mitigasi risiko dalam penyelenggaraan Sistem Pemerintahan Berbasis Elektronik.',
                'kategori' => 'Manajemen Risiko',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'pertanyaan' => 'Bagaimana cara melakukan penilaian risiko?',
                'jawaban' => 'Penilaian risiko dilakukan dengan mengidentifikasi risiko, menentukan level dampak dan kemungkinan, lalu memetakan pada risk matrix untuk mendapatkan tingkat risiko.',
                'kategori' => 'Manajemen Risiko',
                'urutan' => 2,
                'is_active' => true,
            ],
            
            // Kategori: Laporan
            [
                'pertanyaan' => 'Bagaimana cara mengekspor data aset?',
                'jawaban' => 'Gunakan fitur Export yang tersedia di halaman daftar aset. Data dapat diekspor dalam format Excel atau PDF.',
                'kategori' => 'Laporan',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'pertanyaan' => 'Jenis laporan apa saja yang tersedia?',
                'jawaban' => 'Tersedia berbagai laporan seperti Laporan Aset per Unit Kerja, Laporan Pemeliharaan, Laporan Decommission, dan Laporan Risiko.',
                'kategori' => 'Laporan',
                'urutan' => 2,
                'is_active' => true,
            ],
        ];

        $timestamp = Carbon::now();
        
        foreach ($faqs as &$faq) {
            $faq['created_at'] = $timestamp;
            $faq['updated_at'] = $timestamp;
        }

        DB::table('faq_bantuan')->insert($faqs);
    }
}
