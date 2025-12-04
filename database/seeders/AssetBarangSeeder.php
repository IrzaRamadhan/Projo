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

class AssetBarangSeeder extends Seeder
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

        if ($kategoriRisikos->isEmpty() || $levelDampakRisikos->isEmpty() || $levelKemungkinanRisikos->isEmpty()) {
            $this->command->info('Risk management data missing. Please run risk-related seeders first.');
            return;
        }

        // Generate unique kode_bmd and nomor_seri to avoid duplicate entries
        $existingCodes = \App\Models\Asset::pluck('kode_bmd')->toArray();
        $existingSeri = \App\Models\Asset::whereNotNull('nomor_seri')->pluck('nomor_seri')->toArray();
        $counter = 1;

        $generateUniqueCode = function ($prefix) use (&$counter, $existingCodes) {
            do {
                $code = sprintf('%s-%03d', $prefix, $counter);
                $counter++;
            } while (in_array($code, $existingCodes));
            $existingCodes[] = $code; // Add to existing to prevent duplicates in this run
            return $code;
        };

        $generateUniqueSerial = function ($prefix, $number) use ($existingSeri) {
            $serial = $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
            $attempt = 0;
            while (in_array($serial, $existingSeri)) {
                $attempt++;
                $serial = $prefix . str_pad($number + $attempt, 3, '0', STR_PAD_LEFT);
            }
            $existingSeri[] = $serial;
            return $serial;
        };

        // Sample asset barang data - 20 items total (15 TI, 5 Non-TI)
        $assetBarangData = [
            // TI Assets (15 items)
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Laptop Dell Latitude 5520',
                'kode_bmd' => $generateUniqueCode('BMD-LP'),
                'nomor_seri' => $generateUniqueSerial('DL5520', 1),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Admin IT',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 15000000,
                'tanggal_perolehan' => '2023-01-15',
                'keterangan' => 'Laptop untuk keperluan administrasi kantor',
                'lampiran_link' => 'https://www.arise.com/docs/asset-001',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Laptop HP ProBook 450 G8',
                'kode_bmd' => $generateUniqueCode('BMD-LP'),
                'nomor_seri' => $generateUniqueSerial('HP450G8', 2),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Staff IT',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 13500000,
                'tanggal_perolehan' => '2023-02-10',
                'keterangan' => 'Laptop untuk keperluan mobile computing',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Laptop Lenovo ThinkPad E14',
                'kode_bmd' => $generateUniqueCode('BMD-LP'),
                'nomor_seri' => $generateUniqueSerial('LV-E14-', 3),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'pemeliharaan',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Kepala Seksi',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 14200000,
                'tanggal_perolehan' => '2023-03-25',
                'keterangan' => 'Laptop untuk keperluan presentasi dan meeting',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'PC Desktop HP EliteDesk 800 G6',
                'kode_bmd' => $generateUniqueCode('BMD-PC'),
                'nomor_seri' => $generateUniqueSerial('HP800', 4),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Kepala Bagian IT',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 25000000,
                'tanggal_perolehan' => '2022-11-10',
                'keterangan' => 'PC desktop untuk workstation utama',
                'asset_parent_id' => null,
                'is_parent' => true,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'PC Desktop Dell OptiPlex 7090',
                'kode_bmd' => $generateUniqueCode('BMD-PC'),
                'nomor_seri' => $generateUniqueSerial('DL7090', 5),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Admin Sistem',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 22000000,
                'tanggal_perolehan' => '2023-04-18',
                'keterangan' => 'PC desktop untuk server aplikasi',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Monitor LG 24" LED',
                'kode_bmd' => $generateUniqueCode('BMD-MN'),
                'nomor_seri' => $generateUniqueSerial('LG24', 6),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Staff IT',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 5500000,
                'tanggal_perolehan' => '2023-07-05',
                'keterangan' => 'Monitor untuk PC desktop',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => true,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Monitor Dell 27" UltraSharp',
                'kode_bmd' => $generateUniqueCode('BMD-MN'),
                'nomor_seri' => $generateUniqueSerial('DL27US', 7),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Graphic Designer',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 8500000,
                'tanggal_perolehan' => '2023-08-12',
                'keterangan' => 'Monitor untuk desain grafis dan video editing',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Printer HP LaserJet Pro M404n',
                'kode_bmd' => $generateUniqueCode('BMD-PR'),
                'nomor_seri' => $generateUniqueSerial('HP404', 8),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 6,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Staff Administrasi',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 8500000,
                'tanggal_perolehan' => '2023-03-20',
                'keterangan' => 'Printer untuk keperluan cetak dokumen harian',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Printer Canon Pixma G6020',
                'kode_bmd' => $generateUniqueCode('BMD-PR'),
                'nomor_seri' => $generateUniqueSerial('CN-G6020-', 9),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 6,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Staff Umum',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 4500000,
                'tanggal_perolehan' => '2023-09-14',
                'keterangan' => 'Printer inkjet untuk cetak warna dan foto',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Scanner Canon imageFORMULA DR-C225W',
                'kode_bmd' => $generateUniqueCode('BMD-SC'),
                'nomor_seri' => $generateUniqueSerial('CN225', 10),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 6,
                'status' => 'pending',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Operator Scanner',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 12000000,
                'tanggal_perolehan' => '2024-02-28',
                'keterangan' => 'Scanner untuk digitalisasi dokumen',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Router Cisco ISR 4321',
                'kode_bmd' => $generateUniqueCode('BMD-RT'),
                'nomor_seri' => $generateUniqueSerial('CS4321', 11),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Network Administrator',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 35000000,
                'tanggal_perolehan' => '2023-05-10',
                'keterangan' => 'Router utama untuk koneksi jaringan WAN',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Switch Cisco Catalyst 2960-X',
                'kode_bmd' => $generateUniqueCode('BMD-SW'),
                'nomor_seri' => $generateUniqueSerial('CS2960X', 12),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Network Technician',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 18000000,
                'tanggal_perolehan' => '2023-06-22',
                'keterangan' => 'Switch managed untuk distribusi jaringan LAN',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Server Dell PowerEdge R740',
                'kode_bmd' => $generateUniqueCode('BMD-SV'),
                'nomor_seri' => $generateUniqueSerial('DL-R740-', 13),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 6,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'System Administrator',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 125000000,
                'tanggal_perolehan' => '2023-01-05',
                'keterangan' => 'Server database dan aplikasi utama',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'UPS APC Smart-UPS 3000VA',
                'kode_bmd' => $generateUniqueCode('BMD-UP'),
                'nomor_seri' => $generateUniqueSerial('APC3000', 14),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 6,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Facility Manager',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 15000000,
                'tanggal_perolehan' => '2023-07-30',
                'keterangan' => 'UPS untuk backup power server dan jaringan',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Webcam Logitech C920 HD Pro',
                'kode_bmd' => $generateUniqueCode('BMD-WC'),
                'nomor_seri' => $generateUniqueSerial('LG-C920-', 15),
                'kategori' => 'ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Meeting Room Coordinator',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 2500000,
                'tanggal_perolehan' => '2024-01-15',
                'keterangan' => 'Webcam untuk video conference dan meeting online',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],

            // Non-TI Assets (5 items)
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Meja Kantor Kayu Jati',
                'kode_bmd' => $generateUniqueCode('BMD-MJ'),
                'nomor_seri' => null,
                'kategori' => 'non-ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Staff Umum',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 3500000,
                'tanggal_perolehan' => '2024-06-15',
                'keterangan' => 'Meja kantor untuk ruang kerja',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Kursi Kantor Ergonomis',
                'kode_bmd' => $generateUniqueCode('BMD-KR'),
                'nomor_seri' => null,
                'kategori' => 'non-ti',
                'periode_pemeliharaan' => 6,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Staff Administrasi',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 2500000,
                'tanggal_perolehan' => '2024-08-10',
                'keterangan' => 'Kursi ergonomis untuk kenyamanan kerja',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Lemari Arsip 4 Laci',
                'kode_bmd' => $generateUniqueCode('BMD-LA'),
                'nomor_seri' => null,
                'kategori' => 'non-ti',
                'periode_pemeliharaan' => 24,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Arsiparis',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 4200000,
                'tanggal_perolehan' => '2024-03-18',
                'keterangan' => 'Lemari untuk penyimpanan dokumen dan arsip',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'AC Split 2 PK Daikin',
                'kode_bmd' => $generateUniqueCode('BMD-AC'),
                'nomor_seri' => $generateUniqueSerial('DK-2PK-', 19),
                'kategori' => 'non-ti',
                'periode_pemeliharaan' => 3,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Teknisi AC',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 8500000,
                'tanggal_perolehan' => '2024-04-25',
                'keterangan' => 'AC untuk ruang meeting dan kantor',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
            [
                'unit_kerja_id' => $unitKerjas->random()->id,
                'nama_asset' => 'Brankas Kecil Chubb',
                'kode_bmd' => $generateUniqueCode('BMD-BK'),
                'nomor_seri' => $generateUniqueSerial('CB-SAFE-', 20),
                'kategori' => 'non-ti',
                'periode_pemeliharaan' => 12,
                'status' => 'aktif',
                'penanggung_jawab' => $users->isNotEmpty() ? $users->random()->name : 'Bendahara',
                'lokasi_id' => $lokasis->random()->id,
                'sub_kategori_id' => $subKategoris->isNotEmpty() ? $subKategoris->random()->id : null,
                'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                'nilai_perolehan' => 6500000,
                'tanggal_perolehan' => '2024-05-12',
                'keterangan' => 'Brankas untuk penyimpanan dokumen penting dan uang',
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ],
        ];

        $createdAssets = [];

        foreach ($assetBarangData as $data) {
            // Calculate tanggal_pemeliharaan based on periode_pemeliharaan
            $tanggalPemeliharaan = null;
            if ($data['periode_pemeliharaan']) {
                $tanggalPemeliharaan = Carbon::now()->addMonths($data['periode_pemeliharaan']);
            }

            // Create Asset
            $asset = Asset::create([
                'unit_kerja_id' => $data['unit_kerja_id'],
                'nama_asset' => $data['nama_asset'],
                'kode_bmd' => $data['kode_bmd'],
                'nomor_seri' => $data['nomor_seri'],
                'kategori' => $data['kategori'],
                'periode_pemeliharaan' => $data['periode_pemeliharaan'],
                'tanggal_pemeliharaan' => $tanggalPemeliharaan,
                'status' => $data['status'],
                'penanggung_jawab' => $data['penanggung_jawab'],
                'jenis' => 'barang', // Set jenis_asset as barang
            ]);

            // Create AssetBarang
            AssetBarang::create([
                'asset_id' => $asset->id,
                'sub_kategori_id' => $data['sub_kategori_id'],
                // 'penanggung_jawab' => is_numeric($data['penanggung_jawab']) ? $data['penanggung_jawab'] : null,
                'vendor_id' => $data['vendor_id'],
                'nilai_perolehan' => $data['nilai_perolehan'],
                'tanggal_perolehan' => $data['tanggal_perolehan'],
                'kondisi' => 'baik',
                'lampiran_file' => null,
                'lampiran_link' => $data['lampiran_link'] ?? null,
                'keterangan' => $data['keterangan'],
                'asset_parent_id' => $data['asset_parent_id'],
                'is_parent' => $data['is_parent'],
                'is_child' => $data['is_child'],
            ]);

            $createdAssets[] = $asset;
            $this->command->info("Created asset: {$data['nama_asset']} (ID: {$asset->id})");
        }

        // Update parent-child relationship for Monitor (child of PC Desktop)
        $pcDesktop = $createdAssets[3] ?? null; // PC Desktop HP EliteDesk 800 G6 (index 3)
        $monitor = $createdAssets[5] ?? null;   // Monitor LG 24" LED (index 5)

        if ($pcDesktop && $monitor) {
            $monitor->assetBarang->update([
                'asset_parent_id' => $pcDesktop->id,
            ]);
            $this->command->info("Updated Monitor as child of PC Desktop");
        }

        // Create risk assessments for each asset
        foreach ($createdAssets as $index => $asset) {
            // Create 1-2 risk assessments per asset
            $riskCount = rand(1, 2);

            for ($i = 0; $i < $riskCount; $i++) {
                $kategoriRisiko = $kategoriRisikos->random();
                $areaDampak = $areaDampakRisikos->isNotEmpty() ? $areaDampakRisikos->random() : null;
                $levelDampak = $levelDampakRisikos->random();
                $levelKemungkinan = $levelKemungkinanRisikos->random();

                // Calculate nilai_resiko (besaran)
                $nilaiResiko = $levelKemungkinan->nilai * $levelDampak->nilai;

                // Determine label_klasifikasi based on nilai_resiko
                $labelKlasifikasi = match (true) {
                    $nilaiResiko >= 1 && $nilaiResiko <= 5 => 'Sangat Rendah',
                    $nilaiResiko >= 6 && $nilaiResiko <= 10 => 'Rendah',
                    $nilaiResiko >= 11 && $nilaiResiko <= 15 => 'Sedang',
                    $nilaiResiko >= 16 && $nilaiResiko <= 20 => 'Tinggi',
                    $nilaiResiko >= 21 && $nilaiResiko <= 25 => 'Sangat Tinggi',
                    default => 'Tidak Terdefinisi',
                };

                $riskData = [
                    'positif' => [
                        'kejadian' => [
                            'Peningkatan efisiensi operasional melalui otomasi',
                            'Peluang peningkatan kualitas layanan TI',
                            'Kesempatan untuk standardisasi proses',
                            'Potensi penghematan biaya operasional',
                            'Peluang peningkatan keamanan sistem',
                        ],
                        'penyebab' => [
                            'Implementasi teknologi baru yang tepat',
                            'Pelatihan SDM yang memadai',
                            'Dukungan manajemen yang kuat',
                            'Infrastruktur TI yang memadai',
                            'Prosedur operasional yang jelas',
                        ]
                    ],
                    'negatif' => [
                        'kejadian' => [
                            'Kegagalan sistem dapat mengganggu operasional',
                            'Kerusakan hardware dapat menyebabkan downtime',
                            'Ancaman keamanan siber pada aset TI',
                            'Kehilangan data akibat kegagalan backup',
                            'Ketidaktersediaan layanan TI',
                        ],
                        'penyebab' => [
                            'Kurangnya maintenance preventif yang rutin',
                            'SDM operator yang kurang terlatih',
                            'Infrastruktur keamanan yang lemah',
                            'Prosedur backup yang tidak memadai',
                            'Sistem monitoring yang kurang optimal',
                        ]
                    ]
                ];

                $jenis = rand(0, 1) ? 'positif' : 'negatif';
                $kejadianList = $riskData[$jenis]['kejadian'];
                $penyebabList = $riskData[$jenis]['penyebab'];

                AssetRisk::create([
                    'asset_id' => $asset->id,
                    'jenis' => $jenis,
                    'kejadian' => $kejadianList[array_rand($kejadianList)],
                    'penyebab' => $penyebabList[array_rand($penyebabList)],
                    'kategori_risiko_id' => $kategoriRisiko->id,
                    'area_dampak_id' => $areaDampak ? $areaDampak->id : null,
                    'level_dampak_id' => $levelDampak->id,
                    'level_kemungkinan_id' => $levelKemungkinan->id,
                    'nilai_resiko' => $nilaiResiko,
                    'label_klasifikasi' => $labelKlasifikasi,
                    'created_by' => $users->isNotEmpty() ? $users->random()->id : 1,
                ]);
            }

            $this->command->info("Created {$riskCount} risk assessment(s) for asset: {$asset->nama_asset}");
        }

        $totalTI = array_count_values(array_column($assetBarangData, 'kategori'))['ti'] ?? 0;
        $totalNonTI = array_count_values(array_column($assetBarangData, 'kategori'))['non-ti'] ?? 0;

        $this->command->info("AssetBarang seeder completed successfully!");
        $this->command->info("Created {$totalTI} TI assets and {$totalNonTI} Non-TI assets.");
        $this->command->info("Total: " . count($assetBarangData) . " asset barang records with risk assessments.");
    }
}
