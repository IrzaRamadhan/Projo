<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\SubKategori;
use App\Models\Lokasi;
use App\Models\UnitKerja;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first available records from each related table
        $subKategori = SubKategori::first();
        $lokasi = Lokasi::first();
        $unitKerja = UnitKerja::first();
        $vendor = Vendor::first();
        $user = User::first();

        if (!$subKategori || !$lokasi || !$unitKerja || !$vendor || !$user) {
            $this->command->info('Please run other seeders first (SubKategori, Lokasi, UnitKerja, Vendor, User)');
            return;
        }

        // Sample assets data
        $assets = [
            [
                'kode_bmd' => 'BMD.01.001.001',
                'nomor_seri' => 'LNV-TP-X230-001',
                'nama_aset' => 'Laptop Lenovo ThinkPad X230',
                'kategori' => 'ti',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'unit_kerja_id' => $unitKerja->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2023-01-15',
                'nilai_perolehan' => 15000000,
                'kondisi' => 'baik',
                'status' => 'aktif',
                'lampiran_link' => 'https://www.arise.com/'
            ],
            [
                'kode_bmd' => 'BMD.02.001.001',
                'nomor_seri' => 'HP-LJ-P1102W-001',
                'nama_aset' => 'Printer HP LaserJet Pro P1102w',
                'kategori' => 'non-ti',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'unit_kerja_id' => $unitKerja->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2023-03-20',
                'nilai_perolehan' => 8500000,
                'kondisi' => 'rusak-ringan',
                'status' => 'maintenance',
            ],
            [
                'kode_bmd' => 'BMD.01.001.002',
                'nomor_seri' => 'DELL-OP-3020-001',
                'nama_aset' => 'PC Dell OptiPlex 3020',
                'kategori' => 'ti',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'unit_kerja_id' => $unitKerja->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2022-11-10',
                'nilai_perolehan' => 25000000,
                'kondisi' => 'rusak-berat',
                'status' => 'nonaktif',
            ],
            [
                'kode_bmd' => 'BMD.01.002.001',
                'nomor_seri' => 'ASUS-ZB-UX305-001',
                'nama_aset' => 'Laptop ASUS ZenBook UX305FA',
                'kategori' => 'ti',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'unit_kerja_id' => $unitKerja->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2024-02-28',
                'nilai_perolehan' => 12000000,
                'kondisi' => 'baik',
                'status' => 'aktif',
            ],
            [
                'kode_bmd' => 'BMD.03.001.001',
                'nomor_seri' => 'CANON-MP-287-001',
                'nama_aset' => 'Printer Canon PIXMA MP287',
                'kategori' => 'non-ti',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'unit_kerja_id' => $unitKerja->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2023-07-05',
                'nilai_perolehan' => 5500000,
                'kondisi' => 'baik',
                'status' => 'akan-dihapus',
            ],
            [
                'kode_bmd' => 'BMD.01.003.001',
                'nomor_seri' => 'HP-EB-840-001',
                'nama_aset' => 'Laptop HP EliteBook 840',
                'kategori' => 'ti',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'unit_kerja_id' => $unitKerja->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2024-05-10',
                'nilai_perolehan' => 18000000,
                'kondisi' => 'baik',
                'status' => 'pending',
            ],
            [
                'kode_bmd' => 'BMD.02.002.001',
                'nomor_seri' => 'EPSON-L3110-001',
                'nama_aset' => 'Printer Epson L3110',
                'kategori' => 'non-ti',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'unit_kerja_id' => $unitKerja->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2024-06-15',
                'nilai_perolehan' => 3500000,
                'kondisi' => 'baik',
                'status' => 'ditolak',
            ],
        ];

        foreach ($assets as $assetData) {
            Asset::create($assetData);
        }

        $this->command->info('Asset seeder completed successfully!');
    }
}
