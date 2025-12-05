<?php

use App\Models\Asset;
use App\Models\Lokasi;
use App\Models\AssetBarang;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Location Data...\n";

$lokasiCount = Lokasi::count();
echo "Total Locations: $lokasiCount\n";

$assetsWithLocation = \DB::table('assets')
    ->join('asset_barang', 'assets.id', '=', 'asset_barang.asset_id')
    ->join('lokasi', 'asset_barang.lokasi_id', '=', 'lokasi.id')
    ->whereNotNull('lokasi.latitude')
    ->whereNotNull('lokasi.longitude')
    ->count();

echo "Assets with valid location: $assetsWithLocation\n";

if ($assetsWithLocation == 0) {
    echo "No assets have valid location data linked. Creating dummy data for testing...\n";
    
    // Create a dummy location if none exists
    $lokasi = Lokasi::first();
    if (!$lokasi) {
        $lokasi = Lokasi::create([
            'nama' => 'Kantor Pusat',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'alamat' => 'Jakarta'
        ]);
        echo "Created dummy location.\n";
    }

    // Link an asset to this location
    $asset = Asset::where('status', 'aktif')->first();
    if ($asset) {
        // Check if it has asset_barang
        $assetBarang = AssetBarang::where('asset_id', $asset->id)->first();
        if ($assetBarang) {
            $assetBarang->update(['lokasi_id' => $lokasi->id]);
            echo "Linked Asset {$asset->id} to Location {$lokasi->id}\n";
        } else {
            echo "No AssetBarang found for Asset {$asset->id}\n";
        }
    } else {
        echo "No active asset found.\n";
    }
}
