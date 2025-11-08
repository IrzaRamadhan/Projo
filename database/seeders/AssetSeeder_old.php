<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\SubKategori;
use App\Models\Lokasi;
use App\Models\Dinas;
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
        $dinas = Dinas::first();
        $vendor = Vendor::first();
        $user = User::first();

        if (!$subKategori || !$lokasi || !$dinas || !$vendor || !$user) {
            $this->command->info('Please run other seeders first (SubKategori, Lokasi, Dinas, Vendor, User)');
            return;
        }

        // Sample assets data
        $assets = [
            [
                'kode_bmd' => 'BMD.01.001.001',
                'nomor_seri' => 'LNV-TP-X230-001',
                'nama_asset' => 'Laptop Lenovo ThinkPad X230',
                'kategori' => 'ti',
                'jenis_asset' => 'barang',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'dinas_id' => $dinas->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2023-01-15',
                'tanggal_pemeliharaan' => '2023-07-15',
                'periode_pemeliharaan' => '6',
                'nilai_perolehan' => 15000000,
                'kondisi' => 'baik',
                'status' => 'aktif',
                'lampiran_link' => 'https://www.arise.com/',
                'keterangan' => 'Laptop untuk keperluan administrasi kantor'
            ],
            [
                'kode_bmd' => 'BMD.02.001.001',
                'nomor_seri' => 'HP-LJ-P1102W-001',
                'nama_asset' => 'Printer HP LaserJet Pro P1102w',
                'kategori' => 'non-ti',
                'jenis_asset' => 'barang',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'dinas_id' => $dinas->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2023-03-20',
                'tanggal_pemeliharaan' => '2023-09-20',
                'periode_pemeliharaan' => '6',
                'nilai_perolehan' => 8500000,
                'kondisi' => 'rusak-ringan',
                'status' => 'maintenance',
                'keterangan' => 'Printer sedang dalam perbaikan, toner perlu diganti'
            ],
            [
                'kode_bmd' => 'BMD.01.001.002',
                'nomor_seri' => 'DELL-OP-3020-001',
                'nama_asset' => 'PC Dell OptiPlex 3020',
                'kategori' => 'ti',
                'jenis_asset' => 'barang',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'dinas_id' => $dinas->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2022-11-10',
                'tanggal_pemeliharaan' => '2023-11-10',
                'periode_pemeliharaan' => '12',
                'nilai_perolehan' => 25000000,
                'kondisi' => 'rusak-berat',
                'status' => 'nonaktif',
                'keterangan' => 'Motherboard rusak, perlu penggantian komponen utama'
            ],
            [
                'kode_bmd' => 'BMD.01.002.001',
                'nomor_seri' => 'ASUS-ZB-UX305-001',
                'nama_asset' => 'Laptop ASUS ZenBook UX305FA',
                'kategori' => 'ti',
                'jenis_asset' => 'barang',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'dinas_id' => $dinas->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2024-02-28',
                'tanggal_pemeliharaan' => '2024-05-28',
                'periode_pemeliharaan' => '3',
                'nilai_perolehan' => 12000000,
                'kondisi' => 'baik',
                'status' => 'aktif',
                'keterangan' => 'Laptop baru untuk kepala bagian'
            ],
            [
                'kode_bmd' => 'BMD.03.001.001',
                'nomor_seri' => 'CANON-MP-287-001',
                'nama_asset' => 'Printer Canon PIXMA MP287',
                'kategori' => 'non-ti',
                'jenis_asset' => 'barang',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'dinas_id' => $dinas->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2023-07-05',
                'tanggal_pemeliharaan' => '2024-01-05',
                'periode_pemeliharaan' => '6',
                'nilai_perolehan' => 5500000,
                'kondisi' => 'baik',
                'status' => 'akan-dihapus',
                'keterangan' => 'Asset lama akan diganti dengan yang baru'
            ],
            [
                'kode_bmd' => 'BMD.01.003.001',
                'nomor_seri' => 'HP-EB-840-001',
                'nama_asset' => 'Laptop HP EliteBook 840',
                'kategori' => 'ti',
                'jenis_asset' => 'barang',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'dinas_id' => $dinas->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2024-05-10',
                'tanggal_pemeliharaan' => '2024-11-10',
                'periode_pemeliharaan' => '6',
                'nilai_perolehan' => 18000000,
                'kondisi' => 'baik',
                'status' => 'pending',
                'keterangan' => 'Menunggu approval dari atasan'
            ],
            [
                'kode_bmd' => 'BMD.02.002.001',
                'nomor_seri' => 'EPSON-L3110-001',
                'nama_asset' => 'Printer Epson L3110',
                'kategori' => 'non-ti',
                'jenis_asset' => 'barang',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'dinas_id' => $dinas->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2024-06-15',
                'tanggal_pemeliharaan' => '2024-09-15',
                'periode_pemeliharaan' => '3',
                'nilai_perolehan' => 3500000,
                'kondisi' => 'baik',
                'status' => 'ditolak',
                'keterangan' => 'Pengajuan ditolak karena budget tidak mencukupi'
            ],
            // Asset SDM
            [
                'kode_bmd' => 'SDM.01.001.001',
                'nomor_seri' => null,
                'nama_asset' => 'Kepala Dinas Komunikasi dan Informatika',
                'kategori' => 'ti',
                'jenis_asset' => 'sdm',
                'sub_kategori_id' => null,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => null,
                'dinas_id' => $dinas->id,
                'vendor_id' => null,
                'tanggal_perolehan' => '2022-01-01',
                'tanggal_pemeliharaan' => null,
                'periode_pemeliharaan' => null,
                'nilai_perolehan' => null,
                'kondisi' => 'baik',
                'status' => 'aktif',
                'keterangan' => 'Pejabat struktural eselon II'
            ],
            [
                'kode_bmd' => 'SDM.01.002.001',
                'nomor_seri' => null,
                'nama_asset' => 'Sekretaris Dinas',
                'kategori' => 'ti',
                'jenis_asset' => 'sdm',
                'sub_kategori_id' => null,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => null,
                'dinas_id' => $dinas->id,
                'vendor_id' => null,
                'tanggal_perolehan' => '2022-01-01',
                'tanggal_pemeliharaan' => null,
                'periode_pemeliharaan' => null,
                'nilai_perolehan' => null,
                'kondisi' => 'baik',
                'status' => 'aktif',
                'keterangan' => 'Pejabat struktural eselon III'
            ],
            [
                'kode_bmd' => 'SDM.01.003.001',
                'nomor_seri' => null,
                'nama_asset' => 'Kepala Bidang Infrastruktur TI',
                'kategori' => 'ti',
                'jenis_asset' => 'sdm',
                'sub_kategori_id' => null,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => null,
                'dinas_id' => $dinas->id,
                'vendor_id' => null,
                'tanggal_perolehan' => '2022-06-01',
                'tanggal_pemeliharaan' => null,
                'periode_pemeliharaan' => null,
                'nilai_perolehan' => null,
                'kondisi' => 'baik',
                'status' => 'aktif',
                'keterangan' => 'Pejabat struktural eselon III'
            ],
            [
                'kode_bmd' => 'SDM.01.004.001',
                'nomor_seri' => null,
                'nama_asset' => 'Staff Programmer',
                'kategori' => 'ti',
                'jenis_asset' => 'sdm',
                'sub_kategori_id' => null,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => null,
                'dinas_id' => $dinas->id,
                'vendor_id' => null,
                'tanggal_perolehan' => '2023-03-15',
                'tanggal_pemeliharaan' => null,
                'periode_pemeliharaan' => null,
                'nilai_perolehan' => null,
                'kondisi' => 'baik',
                'status' => 'pending',
                'keterangan' => 'Menunggu approval SK pengangkatan'
            ],
        ];

        foreach ($assets as $assetData) {
            Asset::create($assetData);
        }

        $this->command->info('Asset seeder completed successfully!');
    }
}
