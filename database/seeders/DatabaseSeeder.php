<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed master data
        $this->call([
            RoleSeeder::class,
            DinasSeeder::class,
            UnitKerjaSeeder::class,
            UserSeeder::class,
            LokasiSeeder::class,
            VendorSeeder::class,
            SubKategoriSeeder::class,
            KompetensiSeeder::class,
            FaqBantuanSeeder::class,
            JabatanSeeder::class,
            JabatanKompetensiSeeder::class,

            // Asset seeders
            AssetSeeder::class,
            AssetBarangSeeder::class,
            AssetSdmSeeder::class,

            // Risk management seeders
            KategoriRisikoSeeder::class,
            SasaranRisikoSeeder::class,
            AreaDampakRisikoSeeder::class,
            LevelDampakRisikoSeeder::class,
            LevelKemungkinanRisikoSeeder::class,
            RisikoMatrixSeeder::class,
            RiskSettingSeeder::class, // Generic risk settings
        ]);
    }
}
