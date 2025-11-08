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
        $lokasi = Lokasi::first();
        $dinas = Dinas::first();

        if (!$lokasi || !$dinas) {
            $this->command->info('Please run other seeders first (Lokasi, Dinas)');
            return;
        }

        // Sample assets data - Asset Barang
        $assets = [
            [
                'kode_bmd' => 'BMD.01.001.001',
                'nomor_seri' => 'LNV-TP-X230-001',
                'nama_asset' => 'Laptop Lenovo ThinkPad X230',
                'kategori' => 'ti',
                'jenis_asset' => 'barang',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => '2023-07-15',
                'periode_pemeliharaan' => '6',
                'status' => 'aktif',
            ],
            [
                'kode_bmd' => 'BMD.02.001.001',
                'nomor_seri' => 'HP-LJ-P1102W-001',
                'nama_asset' => 'Printer HP LaserJet Pro P1102w',
                'kategori' => 'non-ti',
                'jenis_asset' => 'barang',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => '2023-09-20',
                'periode_pemeliharaan' => '6',
                'status' => 'pemeliharaan',
            ],
            [
                'kode_bmd' => 'BMD.01.001.002',
                'nomor_seri' => 'DELL-OP-3020-001',
                'nama_asset' => 'PC Dell OptiPlex 3020',
                'kategori' => 'ti',
                'jenis_asset' => 'barang',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => '2023-11-10',
                'periode_pemeliharaan' => '12',
                'status' => 'non_aktif',
            ],
            [
                'kode_bmd' => 'BMD.01.002.001',
                'nomor_seri' => 'ASUS-ZB-UX305-001',
                'nama_asset' => 'Laptop ASUS ZenBook UX305FA',
                'kategori' => 'ti',
                'jenis_asset' => 'barang',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => '2024-05-28',
                'periode_pemeliharaan' => '3',
                'status' => 'aktif',
            ],
            [
                'kode_bmd' => 'BMD.03.001.001',
                'nomor_seri' => 'CANON-MP-287-001',
                'nama_asset' => 'Printer Canon PIXMA MP287',
                'kategori' => 'non-ti',
                'jenis_asset' => 'barang',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => '2024-01-05',
                'periode_pemeliharaan' => '6',
                'status' => 'dihapus',
            ],
            [
                'kode_bmd' => 'BMD.01.003.001',
                'nomor_seri' => 'HP-EB-840-001',
                'nama_asset' => 'Laptop HP EliteBook 840',
                'kategori' => 'ti',
                'jenis_asset' => 'barang',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => '2024-11-10',
                'periode_pemeliharaan' => '6',
                'status' => 'pending',
            ],
            [
                'kode_bmd' => 'BMD.02.002.001',
                'nomor_seri' => 'EPSON-L3110-001',
                'nama_asset' => 'Printer Epson L3110',
                'kategori' => 'non-ti',
                'jenis_asset' => 'barang',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => '2024-09-15',
                'periode_pemeliharaan' => '3',
                'status' => 'ditolak',
            ],
            // Asset SDM
            [
                'kode_bmd' => 'SDM.01.001.001',
                'nomor_seri' => null,
                'nama_asset' => 'Kepala Dinas Komunikasi dan Informatika',
                'kategori' => 'ti',
                'jenis_asset' => 'sdm',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => null,
                'periode_pemeliharaan' => null,
                'status' => 'aktif',
            ],
            [
                'kode_bmd' => 'SDM.01.002.001',
                'nomor_seri' => null,
                'nama_asset' => 'Sekretaris Dinas',
                'kategori' => 'ti',
                'jenis_asset' => 'sdm',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => null,
                'periode_pemeliharaan' => null,
                'status' => 'aktif',
            ],
            [
                'kode_bmd' => 'SDM.01.003.001',
                'nomor_seri' => null,
                'nama_asset' => 'Kepala Bidang Infrastruktur TI',
                'kategori' => 'ti',
                'jenis_asset' => 'sdm',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => null,
                'periode_pemeliharaan' => null,
                'status' => 'aktif',
            ],
            [
                'kode_bmd' => 'SDM.01.004.001',
                'nomor_seri' => null,
                'nama_asset' => 'Staff Programmer',
                'kategori' => 'ti',
                'jenis_asset' => 'sdm',
                'lokasi_id' => $lokasi->id,
                'dinas_id' => $dinas->id,
                'tanggal_pemeliharaan' => null,
                'periode_pemeliharaan' => null,
                'status' => 'pending',
            ],
        ];

        foreach ($assets as $assetData) {
            Asset::create($assetData);
        }

        $this->command->info('Asset seeder completed successfully!');
    }
}
