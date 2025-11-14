# Implementasi Parent-Child Relationship untuk Asset Barang

## Perubahan yang Dilakukan

### 1. Database Migration
- **File**: `2025_11_14_180142_add_parent_child_flags_to_asset_barangs_table.php`
- **Perubahan**: Menambahkan 2 kolom boolean baru ke tabel `asset_barangs`:
  - `is_parent`: Menandai apakah asset ini adalah parent dari asset lain
  - `is_child`: Menandai apakah asset ini adalah child dari asset lain
- Kolom `asset_parent_id` sudah ada sebelumnya untuk menyimpan ID parent

### 2. Model (AssetBarang.php)
**Perubahan:**
- Menambahkan `is_parent` dan `is_child` ke array `$fillable`
- Menambahkan casting untuk kedua kolom sebagai boolean
- Menambahkan relasi baru:
  - `parentAsset()`: Relasi belongsTo ke Asset parent
  - `childAssets()`: Relasi hasMany ke child assets

```php
protected $fillable = [
    // ... existing fields
    'is_parent',
    'is_child',
];

protected $casts = [
    'is_parent' => 'boolean',
    'is_child' => 'boolean',
];

// Relasi ke parent asset
public function parentAsset()
{
    return $this->belongsTo(Asset::class, 'asset_parent_id');
}

// Relasi ke child assets
public function childAssets()
{
    return $this->hasMany(AssetBarang::class, 'asset_parent_id', 'asset_id');
}
```

### 3. Controller (AssetBarangController.php)

#### Method `store()` - Create Asset
**Perubahan:**
- Otomatis set `is_child = true` jika `asset_parent_id` diisi
- Otomatis set `is_parent = false` untuk asset baru
- Otomatis update parent asset's `is_parent = true` ketika child ditambahkan

```php
$assetBarangData = [
    // ... existing fields
    'is_parent' => false,
    'is_child' => $request->asset_parent_id ? true : false,
];

// Update parent's is_parent flag
if ($request->asset_parent_id) {
    $parentAsset = Asset::find($request->asset_parent_id);
    if ($parentAsset && $parentAsset->assetBarang) {
        $parentAsset->assetBarang->update(['is_parent' => true]);
    }
}
```

#### Method `update()` - Update Asset
**Perubahan:**
- Update `is_child` berdasarkan apakah `asset_parent_id` diisi atau tidak
- Jika parent berubah:
  - Update old parent: set `is_parent = false` jika tidak punya child lain
  - Update new parent: set `is_parent = true`

```php
// Update is_child based on parent
$assetBarang->assetBarang->update([
    // ... existing fields
    'is_child' => $newParentId ? true : false,
]);

// Handle old parent
if ($oldParentId && $oldParentId != $newParentId) {
    $oldParent = Asset::find($oldParentId);
    if ($oldParent && $oldParent->assetBarang) {
        $hasOtherChildren = AssetBarang::where('asset_parent_id', $oldParentId)
            ->where('asset_id', '!=', $assetBarang->id)
            ->exists();
        
        if (!$hasOtherChildren) {
            $oldParent->assetBarang->update(['is_parent' => false]);
        }
    }
}

// Handle new parent
if ($newParentId) {
    $newParent = Asset::find($newParentId);
    if ($newParent && $newParent->assetBarang) {
        $newParent->assetBarang->update(['is_parent' => true]);
    }
}
```

#### Method `destroy()` - Delete Asset
**Perubahan:**
- Ketika child asset dihapus, cek apakah parent masih punya child lain
- Jika tidak ada child lain, set parent's `is_parent = false`

```php
// Update parent's is_parent flag if this was a child
if ($parentId) {
    $parent = Asset::find($parentId);
    if ($parent && $parent->assetBarang) {
        $hasOtherChildren = AssetBarang::where('asset_parent_id', $parentId)->exists();
        
        if (!$hasOtherChildren) {
            $parent->assetBarang->update(['is_parent' => false]);
        }
    }
}
```

### 4. Seeder (AssetBarangSeeder.php)
**Perubahan:**
- Set default `is_parent = false` dan `is_child = false` untuk semua asset
- Membuat contoh parent-child relationship:
  - Asset pertama dijadikan parent
  - Asset kedua dan ketiga dijadikan child dari asset pertama

```php
// Create some parent-child relationships
$parent->update(['is_parent' => true]);
$child1->update([
    'asset_parent_id' => $parent->asset_id,
    'is_child' => true,
]);
$child2->update([
    'asset_parent_id' => $parent->asset_id,
    'is_child' => true,
]);
```

### 5. Views

#### index.blade.php (List Asset)
**Perubahan:**
- Menampilkan badge pada kolom nama asset:
  - Badge hijau "Parent" untuk parent assets
  - Badge biru "Child" untuk child assets

```blade
@if($asset->assetBarang->is_parent)
<br><span class="badge bg-success badge-sm mt-1"><i class="ri-node-tree"></i> Parent</span>
@elseif($asset->assetBarang->is_child)
<br><span class="badge bg-info badge-sm mt-1"><i class="ri-git-branch-line"></i> Child</span>
@endif
```

#### show.blade.php (Detail Asset)
**Perubahan:**
- Menampilkan informasi status relasi (Parent/Child/Standalone)
- Untuk parent assets: menampilkan daftar child assets dengan link
- Untuk child assets: menampilkan link ke parent asset
- Menambahkan badge dan counter jumlah child untuk parent assets

```blade
<!-- Status Relasi -->
@if($assetBarang->assetBarang && $assetBarang->assetBarang->is_parent)
    <span class="badge bg-success">Parent Asset</span>
    <small class="text-muted ms-2">({{ $childCount }} child assets)</small>
@elseif($assetBarang->assetBarang && $assetBarang->assetBarang->is_child)
    <span class="badge bg-info">Child Asset</span>
@else
    <span class="badge bg-secondary">Standalone Asset</span>
@endif

<!-- Daftar Child Assets (jika parent) -->
@if($assetBarang->assetBarang && $assetBarang->assetBarang->is_parent)
    <ul class="list-unstyled mb-0">
        @foreach($children as $child)
            <li>
                <a href="{{ route('asset-barang.show', $child->asset_id) }}">
                    <i class="ri-corner-down-right-line me-1"></i>{{ $child->asset->nama_asset }}
                </a>
            </li>
        @endforeach
    </ul>
@endif
```

#### create.blade.php & edit.blade.php
- Field `asset_parent_id` sudah ada sebelumnya
- Tidak ada perubahan pada form karena `is_parent` dan `is_child` di-set otomatis oleh controller

## Cara Kerja

### Skenario 1: Membuat Asset Baru dengan Parent
1. User mengisi form dan memilih parent dari dropdown `asset_parent_id`
2. Controller otomatis set:
   - `is_child = true` untuk asset yang dibuat
   - `is_parent = true` untuk parent yang dipilih

### Skenario 2: Mengubah Parent Asset
1. User mengubah `asset_parent_id` dari form edit
2. Controller:
   - Update `is_child` pada asset yang diedit
   - Cek old parent: jika tidak ada child lain, set `is_parent = false`
   - Update new parent: set `is_parent = true`

### Skenario 3: Menghapus Parent dari Asset (set parent = null)
1. User menghapus pilihan parent (set `asset_parent_id = null`)
2. Controller:
   - Set `is_child = false` pada asset
   - Cek old parent: jika tidak ada child lain, set `is_parent = false`

### Skenario 4: Menghapus Child Asset
1. User menghapus child asset
2. Controller:
   - Hapus asset dari database
   - Cek parent: jika tidak ada child lain, set `is_parent = false`

## Testing

### Test Manual
1. Buat asset baru tanpa parent → `is_parent = false`, `is_child = false`
2. Buat asset baru dengan parent → asset baru `is_child = true`, parent `is_parent = true`
3. Edit asset, tambahkan parent → `is_child = true`, parent `is_parent = true`
4. Edit asset, hapus parent → `is_child = false`, parent `is_parent = false` (jika tidak ada child lain)
5. Hapus child asset → parent `is_parent = false` (jika tidak ada child lain)

### Validasi di View
1. Index page: Cek badge Parent/Child muncul dengan benar
2. Show page: Cek status relasi dan daftar child assets tampil
3. Show page: Cek link ke parent asset berfungsi

## Migration History
1. `2025_11_08_000100_create_asset_barangs_table.php` - Tabel awal dengan `asset_parent_id`
2. `2025_11_14_180142_add_parent_child_flags_to_asset_barangs_table.php` - Tambah kolom `is_parent` dan `is_child`
3. `2025_11_14_180143_update_existing_parent_child_relationships.php` - Update data existing berdasarkan `asset_parent_id`

## Notes
- Kolom `is_parent` dan `is_child` di-manage otomatis oleh controller
- User tidak perlu manual mengisi kedua kolom ini
- Kedua kolom ini memudahkan query dan filtering assets berdasarkan relasi parent-child
- Badge visual di UI membantu user memahami struktur hierarki assets
