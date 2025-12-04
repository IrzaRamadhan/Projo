<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetSdm;
use App\Models\AssetSdmSertifikat;
use App\Models\AssetRisk;
use App\Models\UnitKerja;
use App\Models\User;
use App\Models\Jabatan;
use App\Models\Kompetensi;
use App\Models\KategoriRisiko;
use App\Models\AreaDampakRisiko;
use App\Models\LevelDampakRisiko;
use App\Models\LevelKemungkinanRisiko;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class NewAssetSdmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get required data
        $unitKerjas = UnitKerja::all();
        $jabatans = Jabatan::all();
        $kompetensis = Kompetensi::all();
        $users = User::whereHas('role', function ($query) {
            $query->whereNotIn('name', ['diskominfo', 'auditor']);
        })->get();

        // Get risk management data
        $kategoriRisikos = KategoriRisiko::where('is_active', true)->get();
        $areaDampakRisikos = AreaDampakRisiko::where('is_active', true)->get();
        $levelDampakRisikos = LevelDampakRisiko::where('is_active', true)->get();
        $levelKemungkinanRisikos = LevelKemungkinanRisiko::where('is_active', true)->get();

        if ($unitKerjas->isEmpty() || $jabatans->isEmpty()) {
            $this->command->info('Required data missing. Please run UnitKerjaSeeder and JabatanSeeder first.');
            return;
        }

        // Generate unique kode_bmd to avoid duplicate entries
        $existingCodes = \App\Models\Asset::pluck('kode_bmd')->toArray();
        $counter = 1;

        $generateUniqueCode = function ($prefix) use (&$counter, $existingCodes) {
            do {
                $code = sprintf('%s-%04d', $prefix, $counter);
                $counter++;
            } while (in_array($code, $existingCodes));
            $existingCodes[] = $code; // Add to existing to prevent duplicates in this run
            return $code;
        };

        // Status definitions
        $statuses = ['pending', 'aktif', 'pemeliharaan', 'non_aktif', 'dihapus'];

        // Asset SDM TI data templates
        $assetSdmTiTemplates = [
            [
                'nama_asset' => 'Database Administrator',
                'prefix_code' => 'SDM-TI-DBA',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Database Administrator',
                'competencies' => ['Database Management', 'SQL Server', 'MySQL'],
            ],
            [
                'nama_asset' => 'Network Administrator',
                'prefix_code' => 'SDM-TI-NET',
                'periode_pemeliharaan' => 6,
                'jabatan_name' => 'Network Administrator',
                'competencies' => ['Network Configuration', 'Cisco Networking', 'Security Management'],
            ],
            [
                'nama_asset' => 'Software Developer',
                'prefix_code' => 'SDM-TI-DEV',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Programmer',
                'competencies' => ['PHP Programming', 'Laravel Framework', 'JavaScript'],
            ],
            [
                'nama_asset' => 'System Administrator',
                'prefix_code' => 'SDM-TI-SYS',
                'periode_pemeliharaan' => 6,
                'jabatan_name' => 'System Administrator',
                'competencies' => ['Linux Administration', 'Windows Server', 'Virtualization'],
            ],
            [
                'nama_asset' => 'IT Security Specialist',
                'prefix_code' => 'SDM-TI-SEC',
                'periode_pemeliharaan' => 3,
                'jabatan_name' => 'IT Security Officer',
                'competencies' => ['Information Security', 'Penetration Testing', 'Risk Assessment'],
            ],
            [
                'nama_asset' => 'Web Developer',
                'prefix_code' => 'SDM-TI-WEB',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Web Developer',
                'competencies' => ['HTML/CSS', 'React.js', 'Node.js'],
            ],
            [
                'nama_asset' => 'Data Analyst',
                'prefix_code' => 'SDM-TI-DA',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Data Analyst',
                'competencies' => ['Data Analysis', 'Python Programming', 'Statistical Analysis'],
            ],
            [
                'nama_asset' => 'IT Support Specialist',
                'prefix_code' => 'SDM-TI-SUP',
                'periode_pemeliharaan' => 6,
                'jabatan_name' => 'IT Support',
                'competencies' => ['Technical Support', 'Hardware Troubleshooting', 'Help Desk'],
            ],
            [
                'nama_asset' => 'Mobile App Developer',
                'prefix_code' => 'SDM-TI-MOB',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Mobile Developer',
                'competencies' => ['Android Development', 'iOS Development', 'Flutter'],
            ],
            [
                'nama_asset' => 'DevOps Engineer',
                'prefix_code' => 'SDM-TI-OPS',
                'periode_pemeliharaan' => 6,
                'jabatan_name' => 'DevOps Engineer',
                'competencies' => ['Docker', 'Kubernetes', 'CI/CD Pipeline'],
            ],
        ];

        // Asset SDM Non-TI data templates
        $assetSdmNonTiTemplates = [
            [
                'nama_asset' => 'Sekretaris Eksekutif',
                'prefix_code' => 'SDM-NTI-SEK',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Sekretaris',
                'competencies' => ['Office Management', 'Business Communication', 'Administrative Skills'],
            ],
            [
                'nama_asset' => 'Akuntan Senior',
                'prefix_code' => 'SDM-NTI-AKT',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Akuntan',
                'competencies' => ['Financial Accounting', 'Tax Management', 'Budget Planning'],
            ],
            [
                'nama_asset' => 'HR Manager',
                'prefix_code' => 'SDM-NTI-HRM',
                'periode_pemeliharaan' => 6,
                'jabatan_name' => 'HR Manager',
                'competencies' => ['Human Resource Management', 'Recruitment', 'Employee Relations'],
            ],
            [
                'nama_asset' => 'Marketing Specialist',
                'prefix_code' => 'SDM-NTI-MKT',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Marketing Staff',
                'competencies' => ['Digital Marketing', 'Content Creation', 'Market Research'],
            ],
            [
                'nama_asset' => 'Project Manager',
                'prefix_code' => 'SDM-NTI-PM',
                'periode_pemeliharaan' => 6,
                'jabatan_name' => 'Project Manager',
                'competencies' => ['Project Management', 'Team Leadership', 'Risk Management'],
            ],
            [
                'nama_asset' => 'Legal Officer',
                'prefix_code' => 'SDM-NTI-LEG',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Legal Officer',
                'competencies' => ['Legal Analysis', 'Contract Management', 'Compliance'],
            ],
            [
                'nama_asset' => 'Quality Assurance',
                'prefix_code' => 'SDM-NTI-QA',
                'periode_pemeliharaan' => 6,
                'jabatan_name' => 'Quality Assurance',
                'competencies' => ['Quality Control', 'Process Improvement', 'Audit Management'],
            ],
            [
                'nama_asset' => 'Customer Service',
                'prefix_code' => 'SDM-NTI-CS',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Customer Service',
                'competencies' => ['Customer Relations', 'Problem Solving', 'Communication Skills'],
            ],
            [
                'nama_asset' => 'Training Coordinator',
                'prefix_code' => 'SDM-NTI-TRN',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Training Coordinator',
                'competencies' => ['Training Development', 'Learning Management', 'Presentation Skills'],
            ],
            [
                'nama_asset' => 'Administrative Assistant',
                'prefix_code' => 'SDM-NTI-ADM',
                'periode_pemeliharaan' => 12,
                'jabatan_name' => 'Staff Administrasi',
                'competencies' => ['Data Entry', 'Filing Systems', 'Office Software'],
            ],
        ];

        // Generate sample NIPs
        $generateNIP = function ($startYear = 2020) {
            $year = rand($startYear, 2024);
            $month = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
            $sequence = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
            $category = rand(1, 9);
            $check = rand(10, 99);
            return $year . $month . $sequence . $category . $check;
        };

        $createdAssets = [];
        $totalTI = 0;
        $totalNonTI = 0;
        $statusCounts = ['TI' => [], 'Non-TI' => []];

        // Initialize status counters
        foreach ($statuses as $status) {
            $statusCounts['TI'][$status] = 0;
            $statusCounts['Non-TI'][$status] = 0;
        }

        // Create TI SDM Assets (3 data per status = 15 total)
        foreach ($statuses as $status) {
            for ($i = 0; $i < 3; $i++) {
                $template = $assetSdmTiTemplates[($totalTI) % count($assetSdmTiTemplates)];

                // Calculate tanggal_pemeliharaan based on periode_pemeliharaan and status
                $tanggalPemeliharaan = null;
                if ($template['periode_pemeliharaan'] && $status === 'aktif') {
                    $tanggalPemeliharaan = Carbon::now()->addMonths($template['periode_pemeliharaan']);
                }

                // Create Asset
                $asset = Asset::create([
                    'unit_kerja_id' => $unitKerjas->random()->id,
                    'nama_asset' => $template['nama_asset'] . ' - ' . ucfirst($status) . ' #' . ($i + 1),
                    'kode_bmd' => $generateUniqueCode($template['prefix_code']),
                    'nomor_seri' => null, // SDM assets don't have serial numbers
                    'kategori' => 'ti',
                    'periode_pemeliharaan' => $template['periode_pemeliharaan'],
                    'tanggal_pemeliharaan' => $tanggalPemeliharaan,
                    'status' => $status,
                    'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Admin HR',
                    'jenis' => 'sdm',
                ]);

                // Find or use random jabatan
                $jabatan = $jabatans->firstWhere('nama', $template['jabatan_name']) ?? $jabatans->random();

                // Create AssetSdm
                $assetSdm = AssetSdm::create([
                    'asset_id' => $asset->id,
                    'nip' => $generateNIP(),
                    'jabatan_id' => $jabatan->id,
                    'catatan' => 'SDM TI dengan status ' . $status . ' - ' . $template['nama_asset'],
                ]);

                // Create certificates if competencies exist
                if ($kompetensis->isNotEmpty() && !empty($template['competencies'])) {
                    foreach ($template['competencies'] as $competencyName) {
                        $kompetensi = $kompetensis->firstWhere('nama', $competencyName) ?? $kompetensis->random();

                        AssetSdmSertifikat::create([
                            'asset_sdm_id' => $assetSdm->id,
                            'kompetensi_id' => $kompetensi->id,
                            'nama' => 'Sertifikat ' . $competencyName . ' - ' . $asset->nama_asset,
                            'lampiran' => null, // File not uploaded in seeder
                        ]);
                    }
                }

                // Create risk assessment if risk data exists
                if ($kategoriRisikos->isNotEmpty() && $levelDampakRisikos->isNotEmpty() && $levelKemungkinanRisikos->isNotEmpty()) {
                    $kategoriRisiko = $kategoriRisikos->random();
                    $areaDampak = $areaDampakRisikos->isNotEmpty() ? $areaDampakRisikos->random() : null;
                    $levelDampak = $levelDampakRisikos->random();
                    $levelKemungkinan = $levelKemungkinanRisikos->random();

                    $nilaiResiko = $levelKemungkinan->nilai * $levelDampak->nilai;
                    $labelKlasifikasi = match (true) {
                        $nilaiResiko >= 1 && $nilaiResiko <= 5 => 'Sangat Rendah',
                        $nilaiResiko >= 6 && $nilaiResiko <= 10 => 'Rendah',
                        $nilaiResiko >= 11 && $nilaiResiko <= 15 => 'Sedang',
                        $nilaiResiko >= 16 && $nilaiResiko <= 20 => 'Tinggi',
                        $nilaiResiko >= 21 && $nilaiResiko <= 25 => 'Sangat Tinggi',
                        default => 'Tidak Terdefinisi',
                    };

                    AssetRisk::create([
                        'asset_id' => $asset->id,
                        'jenis' => rand(0, 1) ? 'positif' : 'negatif',
                        'kejadian' => 'Risiko terkait asset SDM TI dengan status ' . $status,
                        'penyebab' => 'Faktor kompetensi dan ketersediaan SDM TI',
                        'kategori_risiko_id' => $kategoriRisiko->id,
                        'area_dampak_id' => $areaDampak ? $areaDampak->id : null,
                        'level_dampak_id' => $levelDampak->id,
                        'level_kemungkinan_id' => $levelKemungkinan->id,
                        'nilai_resiko' => $nilaiResiko,
                        'label_klasifikasi' => $labelKlasifikasi,
                        'created_by' => $users->isNotEmpty() ? $users->random()->id : 1,
                    ]);
                }

                $createdAssets[] = $asset;
                $totalTI++;
                $statusCounts['TI'][$status]++;

                $this->command->info("Created TI SDM asset: {$asset->nama_asset} (Status: {$status}, NIP: {$assetSdm->nip})");
            }
        }

        // Create Non-TI SDM Assets (3 data per status = 15 total)
        foreach ($statuses as $status) {
            for ($i = 0; $i < 3; $i++) {
                $template = $assetSdmNonTiTemplates[($totalNonTI) % count($assetSdmNonTiTemplates)];

                // Calculate tanggal_pemeliharaan based on periode_pemeliharaan and status
                $tanggalPemeliharaan = null;
                if ($template['periode_pemeliharaan'] && $status === 'aktif') {
                    $tanggalPemeliharaan = Carbon::now()->addMonths($template['periode_pemeliharaan']);
                }

                // Create Asset
                $asset = Asset::create([
                    'unit_kerja_id' => $unitKerjas->random()->id,
                    'nama_asset' => $template['nama_asset'] . ' - ' . ucfirst($status) . ' #' . ($i + 1),
                    'kode_bmd' => $generateUniqueCode($template['prefix_code']),
                    'nomor_seri' => null, // SDM assets don't have serial numbers
                    'kategori' => 'non-ti',
                    'periode_pemeliharaan' => $template['periode_pemeliharaan'],
                    'tanggal_pemeliharaan' => $tanggalPemeliharaan,
                    'status' => $status,
                    'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Admin HR',
                    'jenis' => 'sdm',
                ]);

                // Find or use random jabatan
                $jabatan = $jabatans->firstWhere('nama', $template['jabatan_name']) ?? $jabatans->random();

                // Create AssetSdm
                $assetSdm = AssetSdm::create([
                    'asset_id' => $asset->id,
                    'nip' => $generateNIP(),
                    'jabatan_id' => $jabatan->id,
                    'catatan' => 'SDM Non-TI dengan status ' . $status . ' - ' . $template['nama_asset'],
                ]);

                // Create certificates if competencies exist
                if ($kompetensis->isNotEmpty() && !empty($template['competencies'])) {
                    foreach ($template['competencies'] as $competencyName) {
                        $kompetensi = $kompetensis->firstWhere('nama', $competencyName) ?? $kompetensis->random();

                        AssetSdmSertifikat::create([
                            'asset_sdm_id' => $assetSdm->id,
                            'kompetensi_id' => $kompetensi->id,
                            'nama' => 'Sertifikat ' . $competencyName . ' - ' . $asset->nama_asset,
                            'lampiran' => null, // File not uploaded in seeder
                        ]);
                    }
                }

                // Create risk assessment if risk data exists
                if ($kategoriRisikos->isNotEmpty() && $levelDampakRisikos->isNotEmpty() && $levelKemungkinanRisikos->isNotEmpty()) {
                    $kategoriRisiko = $kategoriRisikos->random();
                    $areaDampak = $areaDampakRisikos->isNotEmpty() ? $areaDampakRisikos->random() : null;
                    $levelDampak = $levelDampakRisikos->random();
                    $levelKemungkinan = $levelKemungkinanRisikos->random();

                    $nilaiResiko = $levelKemungkinan->nilai * $levelDampak->nilai;
                    $labelKlasifikasi = match (true) {
                        $nilaiResiko >= 1 && $nilaiResiko <= 5 => 'Sangat Rendah',
                        $nilaiResiko >= 6 && $nilaiResiko <= 10 => 'Rendah',
                        $nilaiResiko >= 11 && $nilaiResiko <= 15 => 'Sedang',
                        $nilaiResiko >= 16 && $nilaiResiko <= 20 => 'Tinggi',
                        $nilaiResiko >= 21 && $nilaiResiko <= 25 => 'Sangat Tinggi',
                        default => 'Tidak Terdefinisi',
                    };

                    AssetRisk::create([
                        'asset_id' => $asset->id,
                        'jenis' => rand(0, 1) ? 'positif' : 'negatif',
                        'kejadian' => 'Risiko terkait asset SDM Non-TI dengan status ' . $status,
                        'penyebab' => 'Faktor kompetensi dan ketersediaan SDM Non-TI',
                        'kategori_risiko_id' => $kategoriRisiko->id,
                        'area_dampak_id' => $areaDampak ? $areaDampak->id : null,
                        'level_dampak_id' => $levelDampak->id,
                        'level_kemungkinan_id' => $levelKemungkinan->id,
                        'nilai_resiko' => $nilaiResiko,
                        'label_klasifikasi' => $labelKlasifikasi,
                        'created_by' => $users->isNotEmpty() ? $users->random()->id : 1,
                    ]);
                }

                $createdAssets[] = $asset;
                $totalNonTI++;
                $statusCounts['Non-TI'][$status]++;

                $this->command->info("Created Non-TI SDM asset: {$asset->nama_asset} (Status: {$status}, NIP: {$assetSdm->nip})");
            }
        }

        // Display summary
        $this->command->info("=== ASSET SDM SEEDER COMPLETED ===");
        $this->command->info("");
        $this->command->info("📊 RINGKASAN DATA YANG DIBUAT:");
        $this->command->info("");

        $this->command->info("💼 ASSET SDM TI:");
        foreach ($statuses as $status) {
            $this->command->info("   - {$status}: {$statusCounts['TI'][$status]} data");
        }
        $this->command->info("   Total TI: {$totalTI} data");
        $this->command->info("");

        $this->command->info("👥 ASSET SDM NON-TI:");
        foreach ($statuses as $status) {
            $this->command->info("   - {$status}: {$statusCounts['Non-TI'][$status]} data");
        }
        $this->command->info("   Total Non-TI: {$totalNonTI} data");
        $this->command->info("");

        $this->command->info("🎯 TOTAL KESELURUHAN: " . ($totalTI + $totalNonTI) . " data asset SDM");
        $this->command->info("✅ Seeder berhasil dijalankan dengan lengkap!");
        $this->command->info("");
        $this->command->info("📋 DATA YANG DIBUAT:");
        $this->command->info("   - Asset records: " . ($totalTI + $totalNonTI));
        $this->command->info("   - AssetSdm records: " . ($totalTI + $totalNonTI));
        $totalCertificates = ($totalTI * 3) + ($totalNonTI * 3); // 3 competencies per template on average
        $this->command->info("   - AssetSdmSertifikat records: ~{$totalCertificates}");
        $this->command->info("   - AssetRisk records: " . ($totalTI + $totalNonTI));
    }
}
