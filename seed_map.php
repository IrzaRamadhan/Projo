<?php

use App\Models\Asset;
use App\Models\Lokasi;
use App\Models\AssetBarang;
use App\Models\SubKategori;
use App\Models\Vendor;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Seeding Location Data...\n";

// 1. Ensure a Location exists
$lokasi = Lokasi::firstOrCreate(
    ['nama' => 'Kantor Pusat'],
    [
        'latitude' => -6.200000,
        'longitude' => 106.816666,
        'alamat' => 'Jl. Jend. Sudirman, Jakarta'
    ]
);
echo "Location: {$lokasi->nama} ({$lokasi->latitude}, {$lokasi->longitude})\n";

// 2. Ensure SubKategori and Vendor exist (required for AssetBarang)
$subKategori = SubKategori::firstOrCreate(['nama' => 'Laptop'], ['kategori_id' => 1, 'kode' => 'LPT']); // Assuming kategori_id 1 exists or nullable
$vendor = Vendor::firstOrCreate(['nama' => 'Vendor A'], ['alamat' => 'Jakarta', 'telepon' => '021', 'email' => 'vendor@example.com']);

// 3. Link Assets to Location
$assets = Asset::where('status', 'aktif')->get();
echo "Found " . $assets->count() . " active assets.\n";

foreach ($assets as $asset) {
    $assetBarang = AssetBarang::where('asset_id', $asset->id)->first();
    
    if (!$assetBarang) {
        $assetBarang = AssetBarang::create([
            'asset_id' => $asset->id,
            'sub_kategori_id' => $subKategori->id ?? 1,
            'vendor_id' => $vendor->id ?? 1,
            'lokasi_id' => $lokasi->id,
            'nilai_perolehan' => 10000000,
            'tanggal_perolehan' => now(),
            'kondisi' => 'baik',
            'is_parent' => false,
            'is_child' => false,
        ]);
        echo "Created AssetBarang for Asset {$asset->id}\n";
    } else {
        $assetBarang->update(['lokasi_id' => $lokasi->id]);
        echo "Updated AssetBarang for Asset {$asset->id} with Location\n";
    }
    
    // Randomize location slightly to separate markers
    $lat = -6.200000 + (mt_rand(-100, 100) / 10000);
    $long = 106.816666 + (mt_rand(-100, 100) / 10000);
    
    // Create new location for variety if needed, or just update the one we used
    // For simplicity, let's just update the asset's location to a new unique location record if we want distinct points
    // But to avoid spamming locations, let's just create 3-4 locations.
    
    $randomLokasi = Lokasi::create([
        'nama' => 'Lokasi Aset ' . $asset->id,
        'latitude' => $lat,
        'longitude' => $long,
        'alamat' => 'Jakarta'
    ]);
    
    $assetBarang->update(['lokasi_id' => $randomLokasi->id]);
    echo "Assigned random location to Asset {$asset->id}\n";
}

echo "Done.\n";
