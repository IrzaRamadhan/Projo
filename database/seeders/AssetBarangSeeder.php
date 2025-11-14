<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetBarang;
use App\Models\SubKategori;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class AssetBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get assets with jenis_asset = 'barang'
        $barangAssets = Asset::where('jenis_asset', 'barang')->get();

        if ($barangAssets->isEmpty()) {
            $this->command->info('No barang assets found. Please run AssetSeeder first.');
            return;
        }

        $subKategori = SubKategori::first();
        $user = User::first();
        $vendor = Vendor::first();

        // Detail data untuk setiap asset barang
        $barangDetails = [
            [
                'nilai_perolehan' => 15000000,
                'tanggal_perolehan' => '2023-01-15',
                'kondisi' => 'baik',
                'lampiran_link' => 'https://www.arise.com/',
                'keterangan' => 'Laptop untuk keperluan administrasi kantor'
            ],
            [
                'nilai_perolehan' => 8500000,
                'tanggal_perolehan' => '2023-03-20',
                'kondisi' => 'rusak-ringan',
                'keterangan' => 'Printer sedang dalam perbaikan, toner perlu diganti'
            ],
            [
                'nilai_perolehan' => 25000000,
                'tanggal_perolehan' => '2022-11-10',
                'kondisi' => 'rusak-berat',
                'keterangan' => 'Motherboard rusak, perlu penggantian komponen utama'
            ],
            [
                'nilai_perolehan' => 12000000,
                'tanggal_perolehan' => '2024-02-28',
                'kondisi' => 'baik',
                'keterangan' => 'Laptop baru untuk kepala bagian'
            ],
            [
                'nilai_perolehan' => 5500000,
                'tanggal_perolehan' => '2023-07-05',
                'kondisi' => 'baik',
                'keterangan' => 'Asset lama akan diganti dengan yang baru'
            ],
            [
                'nilai_perolehan' => 18000000,
                'tanggal_perolehan' => '2024-05-10',
                'kondisi' => 'baik',
                'keterangan' => 'Menunggu approval dari atasan'
            ],
            [
                'nilai_perolehan' => 3500000,
                'tanggal_perolehan' => '2024-06-15',
                'kondisi' => 'baik',
                'keterangan' => 'Pengajuan ditolak karena budget tidak mencukupi'
            ],
        ];

        foreach ($barangAssets as $index => $asset) {
            $detail = $barangDetails[$index] ?? [];
            
            AssetBarang::create([
                'asset_id' => $asset->id,
                'sub_kategori_id' => $subKategori?->id,
                'penanggung_jawab' => $user?->id,
                'vendor_id' => $vendor?->id,
                'nilai_perolehan' => $detail['nilai_perolehan'] ?? null,
                'tanggal_perolehan' => $detail['tanggal_perolehan'] ?? null,
                'kondisi' => $detail['kondisi'] ?? 'baik',
                'lampiran_file' => null,
                'lampiran_link' => $detail['lampiran_link'] ?? null,
                'keterangan' => $detail['keterangan'] ?? null,
                'asset_parent_id' => null,
                'is_parent' => false,
                'is_child' => false,
            ]);
        }

        // Create some parent-child relationships
        $allAssetBarangs = AssetBarang::with('asset')->get();
        if ($allAssetBarangs->count() >= 3) {
            // Make first asset a parent with second and third as children
            $parent = $allAssetBarangs->first();
            $child1 = $allAssetBarangs->skip(1)->first();
            $child2 = $allAssetBarangs->skip(2)->first();

            if ($parent && $child1 && $child2) {
                // Update parent
                $parent->update(['is_parent' => true]);

                // Update children
                $child1->update([
                    'asset_parent_id' => $parent->asset_id,
                    'is_child' => true,
                ]);

                $child2->update([
                    'asset_parent_id' => $parent->asset_id,
                    'is_child' => true,
                ]);

                $this->command->info('Created parent-child relationships: 1 parent with 2 children');
            }
        }

        $this->command->info('AssetBarang seeder completed successfully! Created ' . $barangAssets->count() . ' records.');
    }
}
