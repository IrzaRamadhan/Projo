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
            ],
            [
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
                'kategori' => 'ti',
                'sub_kategori_id' => $subKategori->id,
                'lokasi_id' => $lokasi->id,
                'penanggungjawab' => $user->id,
                'unit_kerja_id' => $unitKerja->id,
                'vendor_id' => $vendor->id,
                'tanggal_perolehan' => '2022-11-10',
                'nilai_perolehan' => 25000000,
                'kondisi' => 'rusak-berat',
                'status' => 'end-of-life',
            ],
            [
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
        ];

        foreach ($assets as $assetData) {
            Asset::create($assetData);
        }

        $this->command->info('Asset seeder completed successfully!');
    }
}
