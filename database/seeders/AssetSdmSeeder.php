<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetSdm;
use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class AssetSdmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get assets with jenis = 'sdm'
        $sdmAssets = Asset::where('jenis', 'sdm')->get();

        if ($sdmAssets->isEmpty()) {
            $this->command->info('No SDM assets found. Please run AssetSeeder first.');
            return;
        }

        $jabatan = Jabatan::first();

        // Detail data untuk setiap asset SDM
        $sdmDetails = [
            [
                'nip' => '992729729727297',
                'jabatan_id' => $jabatan?->id,
                'catatan' => 'SDM Catatan'
            ],
            [
                'nip' => '198703152011012002',
                'jabatan_id' => $jabatan?->id,
                'catatan' => 'Pejabat struktural eselon III'
            ],
            [
                'nip' => '199002202015011003',
                'jabatan_id' => $jabatan?->id,
                'catatan' => 'Pejabat struktural eselon III'
            ],
            [
                'nip' => '199205102018012004',
                'jabatan_id' => $jabatan?->id,
                'catatan' => 'Menunggu approval SK pengangkatan'
            ],
        ];

        foreach ($sdmAssets as $index => $asset) {
            $detail = $sdmDetails[$index] ?? [];
            
            AssetSdm::create([
                'asset_id' => $asset->id,
                'nip' => $detail['nip'] ?? null,
                'jabatan_id' => $detail['jabatan_id'] ?? null,
                'catatan' => $detail['catatan'] ?? null,
            ]);
        }

        $this->command->info('AssetSdm seeder completed successfully! Created ' . $sdmAssets->count() . ' records.');
    }
}
