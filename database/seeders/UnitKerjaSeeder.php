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
        
        // Data dinas dengan unit kerjanya
        $dinasWithUnitKerja = [
            [
                'nama_dinas' => 'Dinas Kesehatan',
                'unit_kerja' => [
                    'Bidang Kesehatan Masyarakat',
                    'Bidang Pencegahan dan Pengendalian Penyakit',
                    'Bidang Pelayanan Kesehatan',
                    'Bidang Sumber Daya Kesehatan'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Perhubungan',
                'unit_kerja' => [
                    'Bidang Lalu Lintas & Keselamatan',
                    'Bidang Angkutan Darat/Umum',
                    'Bidang Perhubungan Laut & Udara',
                    'Bidang Sarana & Prasarana Perhubungan'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Pendidikan / Pendidikan & Kebudayaan',
                'unit_kerja' => [
                    'Bidang PAUD & Dikmas',
                    'Bidang Pembinaan SD',
                    'Bidang Pembinaan SMP',
                    'Bidang Kebudayaan / GTK'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Pekerjaan Umum & Penataan Ruang (PUPR)',
                'unit_kerja' => [
                    'Bidang Bina Marga (Jalan & Jembatan)',
                    'Bidang Sumber Daya Air',
                    'Bidang Cipta Karya / Permukiman',
                    'Bidang Tata Ruang',
                    'Bidang Jasa Konstruksi'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Sosial',
                'unit_kerja' => [
                    'Bidang Pemberdayaan Sosial',
                    'Bidang Rehabilitasi & Perlindungan Sosial',
                    'Bidang Penanganan Fakir Miskin',
                    'Bidang Jaminan Sosial'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Lingkungan Hidup (DLH)',
                'unit_kerja' => [
                    'Bidang Tata Lingkungan',
                    'Bidang Pengendalian Pencemaran & Kerusakan',
                    'Bidang Pengelolaan Sampah & Limbah B3',
                    'Bidang Penaatan & Pengawasan Lingkungan'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Komunikasi dan Informatika (Kominfo)',
                'unit_kerja' => [
                    'Bidang Komunikasi Publik',
                    'Bidang Aplikasi Informatika / e-Government',
                    'Bidang Infrastruktur TIK',
                    'Bidang Persandian',
                    'Bidang Statistik & Data'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Pariwisata / Pariwisata & Ekonomi Kreatif',
                'unit_kerja' => [
                    'Bidang Pemasaran & Atraksi',
                    'Bidang Industri Pariwisata',
                    'Bidang Ekonomi Kreatif',
                    'Bidang Pengembangan Destinasi & Data Informasi'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Penanaman Modal & Pelayanan Terpadu Satu Pintu (DPMPTSP)',
                'unit_kerja' => [
                    'Bidang Perencanaan & Pengembangan Investasi',
                    'Bidang Promosi & Kerja Sama Penanaman Modal',
                    'Bidang Pelayanan Perizinan / Non-Perizinan',
                    'Bidang Pengawasan & Pengaduan Layanan'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Tenaga Kerja (Disnaker)',
                'unit_kerja' => [
                    'Bidang Penempatan Tenaga Kerja & Transmigrasi',
                    'Bidang Pelatihan & Produktivitas',
                    'Bidang Hubungan Industrial & Pengawasan Ketenagakerjaan'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Pertanian',
                'unit_kerja' => [
                    'Bidang Tanaman Pangan & Hortikultura',
                    'Bidang Peternakan',
                    'Bidang Sarana & Prasarana Pertanian',
                    'Bidang Penyuluhan Pertanian'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Perindustrian & Perdagangan (Disperindag)',
                'unit_kerja' => [
                    'Bidang Perindustrian',
                    'Bidang Perdagangan Dalam Negeri',
                    'Bidang Pengembangan Ekspor & Perlindungan Konsumen',
                    'Bidang Sarana Distribusi & Logistik'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Kependudukan dan Pencatatan Sipil (Disdukcapil)',
                'unit_kerja' => [
                    'Bidang Pelayanan Pendaftaran Penduduk',
                    'Bidang Pencatatan Sipil',
                    'Bidang Pengelolaan Informasi Administrasi Kependudukan'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Ketahanan Pangan',
                'unit_kerja' => [
                    'Bidang Ketersediaan & Distribusi Pangan',
                    'Bidang Konsumsi & Keamanan Pangan',
                    'Bidang Cadangan Pangan & Kerawanan Pangan'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Pemuda dan Olahraga (Dispora)',
                'unit_kerja' => [
                    'Bidang Kepemudaan',
                    'Bidang Keolahragaan',
                    'Bidang Peningkatan Prestasi & Sarana Olahraga'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Perumahan dan Kawasan Permukiman (Perkim)',
                'unit_kerja' => [
                    'Bidang Perumahan',
                    'Bidang Kawasan Permukiman',
                    'Bidang Prasarana & Sarana Dasar Permukiman'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Perpustakaan dan Kearsipan (Dispusip)',
                'unit_kerja' => [
                    'Bidang Pengembangan Perpustakaan',
                    'Bidang Pembinaan & Pelestarian Arsip',
                    'Bidang Layanan dan Otomasi Informasi'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Pemberdayaan Perempuan & Perlindungan Anak (DPPA)',
                'unit_kerja' => [
                    'Bidang Kualitas Hidup Perempuan',
                    'Bidang Perlindungan Anak',
                    'Bidang Pemberdayaan Masyarakat & Gender'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Pertanahan / Tata Ruang',
                'unit_kerja' => [
                    'Bidang Pengadaan Tanah & Penatagunaan',
                    'Bidang Pengendalian Pemanfaatan Ruang',
                    'Bidang Pemetaan & Informasi Pertanahan'
                ]
            ],
            [
                'nama_dinas' => 'Dinas Kepemudaan, Olahraga, dan Pariwisata (Gabungan)',
                'unit_kerja' => [
                    'Bidang Kepemudaan',
                    'Bidang Keolahragaan',
                    'Bidang Pengembangan Pariwisata',
                    'Bidang Ekonomi Kreatif'
                ]
            ],
        ];

        // Mapping nama dinas dari seeder dengan nama dinas di database
        $dinasMapping = [
            'Dinas Kesehatan' => 'Dinas Kesehatan',
            'Dinas Perhubungan' => 'Dinas Perhubungan',
            'Dinas Pendidikan / Pendidikan & Kebudayaan' => 'Dinas Pendidikan',
            'Dinas Pekerjaan Umum & Penataan Ruang (PUPR)' => 'Dinas Pekerjaan Umum & Penataan Ruang',
            'Dinas Sosial' => 'Dinas Sosial',
            'Dinas Lingkungan Hidup (DLH)' => 'Dinas Lingkungan Hidup',
            'Dinas Komunikasi dan Informatika (Kominfo)' => 'Dinas Komunikasi dan Informatika',
            'Dinas Pariwisata / Pariwisata & Ekonomi Kreatif' => 'Dinas Pariwisata & Ekonomi Kreatif',
            'Dinas Penanaman Modal & Pelayanan Terpadu Satu Pintu (DPMPTSP)' => 'Dinas Penanaman Modal & Pelayanan Terpadu Satu Pintu',
            'Dinas Tenaga Kerja (Disnaker)' => 'Dinas Tenaga Kerja',
            'Dinas Pertanian' => 'Dinas Pertanian',
            'Dinas Perindustrian & Perdagangan (Disperindag)' => 'Dinas Koperasi, UKM & Perdagangan',
            'Dinas Kependudukan dan Pencatatan Sipil (Disdukcapil)' => 'Dinas Kependudukan dan Pencatatan Sipil',
            'Dinas Ketahanan Pangan' => 'Dinas Ketahanan Pangan',
            'Dinas Pemuda dan Olahraga (Dispora)' => 'Dinas Pemuda dan Olahraga',
            'Dinas Perumahan dan Kawasan Permukiman (Perkim)' => 'Dinas Perumahan dan Kawasan Permukiman',
            'Dinas Perpustakaan dan Kearsipan (Dispusip)' => 'Dinas Perpustakaan dan Kearsipan',
            'Dinas Pemberdayaan Perempuan & Perlindungan Anak (DPPA)' => 'Dinas Pemberdayaan Perempuan & Perlindungan Anak',
            'Dinas Pertanahan / Tata Ruang' => 'Dinas Pertanahan & Tata Ruang',
            'Dinas Kepemudaan, Olahraga, dan Pariwisata (Gabungan)' => 'Dinas Koperasi, UKM, Olahraga, dan Pariwisata (Gabungan)',
        ];

        foreach ($dinasWithUnitKerja as $data) {
            $namaDinas = $data['nama_dinas'];
            $mappedNamaDinas = $dinasMapping[$namaDinas] ?? $namaDinas;
            
            // Ambil ID dinas dari database
            $dinas = DB::table('dinas')
                ->where('nama', $mappedNamaDinas)
                ->first();

            if ($dinas) {
                // Insert unit kerja untuk dinas ini
                foreach ($data['unit_kerja'] as $namaUnitKerja) {
                    // Generate code dari nama unit kerja
                    $code = $this->generateCode($namaUnitKerja);
                    
                    DB::table('unit_kerja')->insertOrIgnore([
                        'name' => $namaUnitKerja,
                        'code' => $code,
                        'dinas_id' => $dinas->id,
                        'description' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    /**
     * Generate code dari nama unit kerja
     */
    private function generateCode(string $name): string
    {
        // Ambil kata-kata penting dan buat akronim
        $words = preg_split('/[\s\-\/&]+/', $name);
        $code = '';
        
        foreach ($words as $word) {
            // Skip kata-kata umum
            if (in_array(strtolower($word), ['dan', 'atau', 'di', 'ke', 'dari'])) {
                continue;
            }
            
            // Ambil huruf pertama
            if (strlen($word) > 0 && $word[0] !== '(') {
                $code .= strtoupper($word[0]);
            }
        }
        
        return $code ?: 'UK';
    }
}
