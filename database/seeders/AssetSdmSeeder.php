<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetSdm;
use App\Models\UnitKerja;
use Illuminate\Database\Seeder;

class AssetSdmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get assets with jenis_asset = 'sdm'
        $sdmAssets = Asset::where('jenis_asset', 'sdm')->get();

        if ($sdmAssets->isEmpty()) {
            $this->command->info('No SDM assets found. Please run AssetSeeder first.');
            return;
        }

        $unitKerja = UnitKerja::first();

        // Detail data untuk setiap asset SDM
        $sdmDetails = [
            [
                'nip' => '198501012010011001',
                'jabatan' => 'Kepala Dinas',
                'catatan' => 'Pejabat struktural eselon II'
            ],
            [
                'nip' => '198703152011012002',
                'jabatan' => 'Sekretaris Dinas',
                'catatan' => 'Pejabat struktural eselon III'
            ],
            [
                'nip' => '199002202015011003',
                'jabatan' => 'Kepala Bidang',
                'catatan' => 'Pejabat struktural eselon III'
            ],
            [
                'nip' => '199205102018012004',
                'jabatan' => 'Staff Programmer',
                'catatan' => 'Menunggu approval SK pengangkatan'
            ],
        ];

        foreach ($sdmAssets as $index => $asset) {
            $detail = $sdmDetails[$index] ?? [];
            
            AssetSdm::create([
                'asset_id' => $asset->id,
                'unit_kerja_id' => $unitKerja?->id,
                'nip' => $detail['nip'] ?? null,
                'jabatan' => $detail['jabatan'] ?? 'Staff',
                'sdm_parent_id' => null,
                'catatan' => $detail['catatan'] ?? null,
            ]);
        }

        $this->command->info('AssetSdm seeder completed successfully! Created ' . $sdmAssets->count() . ' records.');
    }
}
