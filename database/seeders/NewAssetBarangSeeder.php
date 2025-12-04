<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetBarang;
use App\Models\AssetRisk;
use App\Models\SubKategori;
use App\Models\UnitKerja;
use App\Models\Lokasi;
use App\Models\User;
use App\Models\Vendor;
use App\Models\KategoriRisiko;
use App\Models\AreaDampakRisiko;
use App\Models\LevelDampakRisiko;
use App\Models\LevelKemungkinanRisiko;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class NewAssetBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get required data
        $unitKerjas = UnitKerja::all();
        $lokasis = Lokasi::all();
        $subKategoris = SubKategori::all();
        $vendors = Vendor::all();
        $users = User::whereHas('role', function ($query) {
            $query->whereNotIn('name', ['diskominfo', 'auditor']);
        })->get();

        // Get risk management data
        $kategoriRisikos = KategoriRisiko::where('is_active', true)->get();
        $areaDampakRisikos = AreaDampakRisiko::where('is_active', true)->get();
        $levelDampakRisikos = LevelDampakRisiko::where('is_active', true)->get();
        $levelKemungkinanRisikos = LevelKemungkinanRisiko::where('is_active', true)->get();

        if ($unitKerjas->isEmpty() || $lokasis->isEmpty()) {
            $this->command->info('Required data missing. Please run UnitKerjaSeeder and LokasiSeeder first.');
            return;
        }

        // Generate unique kode_bmd and nomor_seri to avoid duplicate entries
        $existingCodes = \App\Models\Asset::pluck('kode_bmd')->toArray();
        $existingSeri = \App\Models\Asset::whereNotNull('nomor_seri')->pluck('nomor_seri')->toArray();
        $counter = 1;

        $generateUniqueCode = function ($prefix) use (&$counter, $existingCodes) {
            do {
                $code = sprintf('%s-%04d', $prefix, $counter);
                $counter++;
            } while (in_array($code, $existingCodes));
            $existingCodes[] = $code; // Add to existing to prevent duplicates in this run
            return $code;
        };

        $generateUniqueSerial = function ($prefix, $number) use ($existingSeri) {
            $serial = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
            $attempt = 0;
            while (in_array($serial, $existingSeri)) {
                $attempt++;
                $serial = $prefix . str_pad($number + $attempt, 4, '0', STR_PAD_LEFT);
            }
            $existingSeri[] = $serial;
            return $serial;
        };

        // Status definitions
        $statuses = ['pending', 'aktif', 'pemeliharaan', 'non_aktif', 'dihapus'];

        // Asset TI data templates
        $assetTiTemplates = [
            [
                'nama_asset' => 'Laptop Dell Latitude 5520',
                'prefix_code' => 'TI-LP',
                'prefix_serial' => 'DL5520',
                'periode_pemeliharaan' => 12,
                'nilai_perolehan' => 15000000,
                'keterangan' => 'Laptop untuk keperluan administrasi kantor',
            ],
            [
                'nama_asset' => 'Desktop PC HP EliteDesk 800',
                'prefix_code' => 'TI-PC',
                'prefix_serial' => 'HP800',
                'periode_pemeliharaan' => 12,
                'nilai_perolehan' => 22000000,
                'keterangan' => 'PC desktop untuk workstation',
            ],
            [
                'nama_asset' => 'Monitor Dell 24 Inch',
                'prefix_code' => 'TI-MN',
                'prefix_serial' => 'DL24',
                'periode_pemeliharaan' => 24,
                'nilai_perolehan' => 3500000,
                'keterangan' => 'Monitor untuk PC desktop',
            ],
            [
                'nama_asset' => 'Printer HP LaserJet Pro',
                'prefix_code' => 'TI-PR',
                'prefix_serial' => 'HP404',
                'periode_pemeliharaan' => 6,
                'nilai_perolehan' => 8500000,
                'keterangan' => 'Printer untuk keperluan cetak dokumen',
            ],
            [
                'nama_asset' => 'Scanner Canon imageFORMULA',
                'prefix_code' => 'TI-SC',
                'prefix_serial' => 'CN225',
                'periode_pemeliharaan' => 12,
                'nilai_perolehan' => 12000000,
                'keterangan' => 'Scanner untuk digitalisasi dokumen',
            ],
            [
                'nama_asset' => 'Router Cisco ISR 4321',
                'prefix_code' => 'TI-RT',
                'prefix_serial' => 'CS4321',
                'periode_pemeliharaan' => 24,
                'nilai_perolehan' => 35000000,
                'keterangan' => 'Router untuk jaringan WAN',
            ],
            [
                'nama_asset' => 'Switch Cisco Catalyst 2960',
                'prefix_code' => 'TI-SW',
                'prefix_serial' => 'CS2960',
                'periode_pemeliharaan' => 24,
                'nilai_perolehan' => 18000000,
                'keterangan' => 'Switch managed untuk jaringan LAN',
            ],
            [
                'nama_asset' => 'Server Dell PowerEdge R740',
                'prefix_code' => 'TI-SV',
                'prefix_serial' => 'DLR740',
                'periode_pemeliharaan' => 6,
                'nilai_perolehan' => 125000000,
                'keterangan' => 'Server database dan aplikasi',
            ],
            [
                'nama_asset' => 'UPS APC Smart-UPS 3000VA',
                'prefix_code' => 'TI-UP',
                'prefix_serial' => 'APC3000',
                'periode_pemeliharaan' => 12,
                'nilai_perolehan' => 15000000,
                'keterangan' => 'UPS untuk backup power server',
            ],
            [
                'nama_asset' => 'Webcam Logitech C920 HD',
                'prefix_code' => 'TI-WC',
                'prefix_serial' => 'LGC920',
                'periode_pemeliharaan' => 18,
                'nilai_perolehan' => 2500000,
                'keterangan' => 'Webcam untuk video conference',
            ],
        ];

        // Asset Non-TI data templates
        $assetNonTiTemplates = [
            [
                'nama_asset' => 'Meja Kantor Kayu Jati',
                'prefix_code' => 'NTI-MJ',
                'prefix_serial' => null,
                'periode_pemeliharaan' => 24,
                'nilai_perolehan' => 3500000,
                'keterangan' => 'Meja kantor untuk ruang kerja',
            ],
            [
                'nama_asset' => 'Kursi Kantor Ergonomis',
                'prefix_code' => 'NTI-KR',
                'prefix_serial' => null,
                'periode_pemeliharaan' => 12,
                'nilai_perolehan' => 2500000,
                'keterangan' => 'Kursi ergonomis untuk kenyamanan kerja',
            ],
            [
                'nama_asset' => 'Lemari Arsip 4 Laci',
                'prefix_code' => 'NTI-LA',
                'prefix_serial' => null,
                'periode_pemeliharaan' => 36,
                'nilai_perolehan' => 4200000,
                'keterangan' => 'Lemari untuk penyimpanan dokumen',
            ],
            [
                'nama_asset' => 'AC Split 2 PK Daikin',
                'prefix_code' => 'NTI-AC',
                'prefix_serial' => 'DK2PK',
                'periode_pemeliharaan' => 6,
                'nilai_perolehan' => 8500000,
                'keterangan' => 'AC untuk ruang meeting dan kantor',
            ],
            [
                'nama_asset' => 'Brankas Kecil Chubb',
                'prefix_code' => 'NTI-BK',
                'prefix_serial' => 'CBSAFE',
                'periode_pemeliharaan' => 24,
                'nilai_perolehan' => 6500000,
                'keterangan' => 'Brankas untuk penyimpanan dokumen penting',
            ],
            [
                'nama_asset' => 'Papan Tulis Whiteboard',
                'prefix_code' => 'NTI-WB',
                'prefix_serial' => null,
                'periode_pemeliharaan' => 24,
                'nilai_perolehan' => 1200000,
                'keterangan' => 'Papan tulis untuk meeting dan presentasi',
            ],
            [
                'nama_asset' => 'Proyektor Epson EB-X41',
                'prefix_code' => 'NTI-PJ',
                'prefix_serial' => 'EPX41',
                'periode_pemeliharaan' => 12,
                'nilai_perolehan' => 7500000,
                'keterangan' => 'Proyektor untuk presentasi',
            ],
            [
                'nama_asset' => 'Filling Cabinet 3 Drawer',
                'prefix_code' => 'NTI-FC',
                'prefix_serial' => null,
                'periode_pemeliharaan' => 36,
                'nilai_perolehan' => 2800000,
                'keterangan' => 'Filing cabinet untuk arsip dokumen',
            ],
            [
                'nama_asset' => 'Mesin Penghancur Kertas',
                'prefix_code' => 'NTI-SH',
                'prefix_serial' => 'FLW12',
                'periode_pemeliharaan' => 12,
                'nilai_perolehan' => 3200000,
                'keterangan' => 'Mesin penghancur untuk dokumen rahasia',
            ],
            [
                'nama_asset' => 'Dispenser Air Galon',
                'prefix_code' => 'NTI-DS',
                'prefix_serial' => 'AQG21',
                'periode_pemeliharaan' => 6,
                'nilai_perolehan' => 1500000,
                'keterangan' => 'Dispenser air untuk keperluan kantor',
            ],
        ];

        $createdAssets = [];
        $totalTI = 0;
        $totalNonTI = 0;
        $statusCounts = ['TI' => [], 'Non-TI' => []];

        // Initialize status counters
        foreach ($statuses as $status) {
            $statusCounts['TI'][$status] = 0;
            $statusCounts['Non-TI'][$status] = 0;
        }

        // Create TI Assets (3 data per status = 15 total)
        foreach ($statuses as $status) {
            for ($i = 0; $i < 3; $i++) {
                $template = $assetTiTemplates[($totalTI) % count($assetTiTemplates)];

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
                    'nomor_seri' => $template['prefix_serial'] ? $generateUniqueSerial($template['prefix_serial'], $totalTI + 1) : null,
                    'kategori' => 'ti',
                    'periode_pemeliharaan' => $template['periode_pemeliharaan'],
                    'tanggal_pemeliharaan' => $tanggalPemeliharaan,
                    'status' => $status,
                    'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Admin IT',
                    'jenis' => 'barang',
                ]);

                // Create AssetBarang
                AssetBarang::create([
                    'asset_id' => $asset->id,
                    'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                    'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                    'nilai_perolehan' => $template['nilai_perolehan'],
                    'tanggal_perolehan' => Carbon::now()->subDays(rand(30, 365))->format('Y-m-d'),
                    'kondisi' => $status === 'aktif' ? 'baik' : ($status === 'pemeliharaan' ? 'rusak-ringan' : 'baik'),
                    'lampiran_file' => null,
                    'lampiran_link' => 'https://www.arise.com/docs/asset-' . $asset->id,
                    'keterangan' => $template['keterangan'] . ' (Status: ' . ucfirst($status) . ')',
                    'asset_parent_id' => null,
                    'is_parent' => false,
                    'is_child' => false,
                ]);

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
                        'kejadian' => 'Risiko terkait asset TI dengan status ' . $status,
                        'penyebab' => 'Faktor operasional dan teknis asset TI',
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

                $this->command->info("Created TI asset: {$asset->nama_asset} (Status: {$status})");
            }
        }

        // Create Non-TI Assets (3 data per status = 15 total)
        foreach ($statuses as $status) {
            for ($i = 0; $i < 3; $i++) {
                $template = $assetNonTiTemplates[($totalNonTI) % count($assetNonTiTemplates)];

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
                    'nomor_seri' => $template['prefix_serial'] ? $generateUniqueSerial($template['prefix_serial'], $totalNonTI + 1) : null,
                    'kategori' => 'non-ti',
                    'periode_pemeliharaan' => $template['periode_pemeliharaan'],
                    'tanggal_pemeliharaan' => $tanggalPemeliharaan,
                    'status' => $status,
                    'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Staff Umum',
                    'jenis' => 'barang',
                ]);

                // Create AssetBarang
                AssetBarang::create([
                    'asset_id' => $asset->id,
                    'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                    'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                    'nilai_perolehan' => $template['nilai_perolehan'],
                    'tanggal_perolehan' => Carbon::now()->subDays(rand(30, 365))->format('Y-m-d'),
                    'kondisi' => $status === 'aktif' ? 'baik' : ($status === 'pemeliharaan' ? 'rusak-ringan' : 'baik'),
                    'lampiran_file' => null,
                    'lampiran_link' => 'https://www.arise.com/docs/asset-' . $asset->id,
                    'keterangan' => $template['keterangan'] . ' (Status: ' . ucfirst($status) . ')',
                    'asset_parent_id' => null,
                    'is_parent' => false,
                    'is_child' => false,
                ]);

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
                        'kejadian' => 'Risiko terkait asset Non-TI dengan status ' . $status,
                        'penyebab' => 'Faktor operasional dan perawatan asset Non-TI',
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

                $this->command->info("Created Non-TI asset: {$asset->nama_asset} (Status: {$status})");
            }
        }

        // Display summary
        $this->command->info("=== ASSET BARANG SEEDER COMPLETED ===");
        $this->command->info("");
        $this->command->info("📊 RINGKASAN DATA YANG DIBUAT:");
        $this->command->info("");

        $this->command->info("🖥️  ASSET TI:");
        foreach ($statuses as $status) {
            $this->command->info("   - {$status}: {$statusCounts['TI'][$status]} data");
        }
        $this->command->info("   Total TI: {$totalTI} data");
        $this->command->info("");

        $this->command->info("🪑  ASSET NON-TI:");
        foreach ($statuses as $status) {
            $this->command->info("   - {$status}: {$statusCounts['Non-TI'][$status]} data");
        }
        $this->command->info("   Total Non-TI: {$totalNonTI} data");
        $this->command->info("");

        $this->command->info("🎯 TOTAL KESELURUHAN: " . ($totalTI + $totalNonTI) . " data asset barang");
        $this->command->info("✅ Seeder berhasil dijalankan dengan lengkap!");
    }
}
