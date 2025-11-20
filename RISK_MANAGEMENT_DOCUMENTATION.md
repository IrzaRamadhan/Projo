# Dokumentasi Manajemen Risiko SPBE

## Ringkasan Implementasi

Fitur Manajemen Risiko SPBE telah diimplementasikan sesuai dengan **PermenPANRB No. 5 Tahun 2020 Bab III** untuk mendukung penilaian dan pengelolaan risiko pada aset SPBE di Arise Digital App.

---

## 📋 DAFTAR FILE YANG DIBUAT

### 1. **Database Migrations**
```
database/migrations/
├── 2024_01_01_000001_create_risk_settings_table.php
├── 2024_01_01_000002_create_risk_matrix_configs_table.php
└── 2024_01_01_000003_create_asset_risks_table.php
```

### 2. **Models**
```
app/Models/
├── RiskSetting.php
├── RiskMatrixConfig.php
└── AssetRisk.php
```

### 3. **Services**
```
app/Services/
└── RiskCalculationService.php
```

### 4. **Controllers**
```
app/Http/Controllers/
├── Diskominfo/RiskSettingController.php
└── Admin/AssetBarangController.php (MODIFIED)
```

### 5. **Routes**
```
routes/
├── risk-management.php (NEW)
└── web.php (MODIFIED - added require risk-management.php)
```

### 6. **Views**
```
resources/views/
├── diskominfo/risk_settings/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── matrix.blade.php
└── assets/partials/
    └── risk_form.blade.php
```

---

## 🚀 CARA INSTALASI

### Step 1: Jalankan Migrasi Database
```bash
php artisan migrate
```

### Step 2: Inisialisasi Data Default
Akses halaman berikut sebagai user dengan role **diskominfo**:
```
/diskominfo/risk-settings/initialize
```

Atau gunakan route name:
```php
route('diskominfo.risk-settings.initialize')
```

Data default yang akan dibuat:
- **Kategori Risiko**: Strategis, Operasional, Keamanan Informasi, Kepatuhan
- **Area Dampak**: Layanan Publik, Keuangan, Reputasi, Operasional, Teknologi
- **Level Kemungkinan**: 1-5 (Sangat Rendah hingga Sangat Tinggi)
- **Level Dampak**: 1-5 (Sangat Rendah hingga Sangat Tinggi)
- **Matriks Risiko**: 25 kombinasi (5×5)

### Step 3: Integrasikan Form Risiko ke View Asset
Tambahkan partial form risiko di `resources/views/asset-barang/create.blade.php` dan `edit.blade.php`:

```blade
{{-- Setelah form asset barang --}}
@include('assets.partials.risk_form')
```

---

## 👥 ROLE & AKSES

### 1. **Role: `diskominfo` (Admin Kota)**
**Hak Akses:**
- ✅ CRUD Master Konfigurasi Risiko (Kategori, Area Dampak, Level)
- ✅ Edit Matriks Analisis Risiko (5×5)
- ✅ Inisialisasi Data Default
- ✅ Lihat semua penilaian risiko aset

**Routes yang dapat diakses:**
```php
/diskominfo/risk-settings                    // Index
/diskominfo/risk-settings/create             // Create
/diskominfo/risk-settings/{id}/edit          // Edit
/diskominfo/risk-settings/matrix             // Matrix Configuration
/diskominfo/risk-settings/initialize         // Initialize Default Data
```

### 2. **Role: `admin dinas` / `opd`**
**Hak Akses:**
- ✅ Melakukan Penilaian Risiko pada Aset (saat create/edit aset)
- ✅ Update status penanganan risiko
- ❌ TIDAK BISA mengubah konfigurasi risiko

**Routes yang dapat diakses:**
```php
/asset-barang/create    // Include risk assessment form
/asset-barang/{id}/edit // Include risk assessment form
```

---

## 📊 STRUKTUR DATABASE

### Tabel: `risk_settings`
Menyimpan master konfigurasi risiko.

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | bigint | Primary key |
| name | string | Nama konfigurasi |
| type | enum | kategori_risiko, area_dampak, level_possibility, level_impact |
| value | integer | Skor level (1-5) untuk level_possibility/level_impact |
| description | text | Deskripsi konfigurasi |
| order_index | integer | Urutan tampilan |
| selera_risiko_min | integer | Minimum selera risiko (khusus kategori_risiko) |
| is_active | boolean | Status aktif |
| timestamps | - | created_at, updated_at |

### Tabel: `risk_matrix_configs`
Menyimpan matriks analisis risiko (5×5).

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | bigint | Primary key |
| level_possibility | integer | Level kemungkinan (1-5) |
| level_impact | integer | Level dampak (1-5) |
| besaran_risiko | integer | Hasil perhitungan (1-25) |
| risk_category | string | Kategori: Rendah, Sedang, Tinggi, Sangat Tinggi |
| color_code | string | Kode warna untuk visualisasi |
| timestamps | - | created_at, updated_at |

**Unique Constraint:** `level_possibility + level_impact`

### Tabel: `asset_risks`
Menyimpan hasil penilaian risiko untuk setiap aset.

| Kolom | Tipe | Deskripsi |
|-------|------|-----------|
| id | bigint | Primary key |
| asset_id | bigint | FK ke assets (cascade) |
| jenis_risiko | enum | positif, negatif |
| kejadian | text | Deskripsi kejadian risiko |
| penyebab | text | Penyebab risiko |
| dampak | text | Dampak dari risiko |
| risk_setting_kategori_id | bigint | FK ke risk_settings (kategori) |
| risk_setting_area_dampak_id | bigint | FK ke risk_settings (area dampak) |
| level_kemungkinan | integer | Skor 1-5 (input user) |
| level_dampak | integer | Skor 1-5 (input user) |
| besaran_risiko | integer | Hasil kalkulasi otomatis |
| keputusan_penanganan | enum | ya, tidak (hasil evaluasi otomatis) |
| prioritas | integer | Urutan prioritas penanganan |
| rencana_penanganan | text | Rencana mitigasi |
| target_penanganan | date | Target penanganan |
| status_penanganan | enum | belum_ditangani, dalam_proses, selesai |
| created_by | bigint | FK ke users |
| updated_by | bigint | FK ke users |
| timestamps | - | created_at, updated_at |

---

## 🧮 LOGIKA BISNIS

### 1. Perhitungan Besaran Risiko
```
Besaran Risiko = Level Kemungkinan × Level Dampak
Range: 1-25
```

**Kategori Risiko:**
- 1-4: Rendah (🟢 Hijau)
- 5-9: Sedang (🟡 Kuning)
- 10-16: Tinggi (🟠 Oranye)
- 17-25: Sangat Tinggi (🔴 Merah)

### 2. Keputusan Penanganan (Otomatis)
```php
if (Besaran Risiko >= Selera Risiko Minimum dari Kategori) {
    Keputusan = "ya" (Perlu Ditangani)
} else {
    Keputusan = "tidak" (Tidak Perlu Ditangani)
}
```

### 3. Prioritas Penanganan
```
Besaran 17-25 → Prioritas 4 (Sangat Tinggi)
Besaran 10-16 → Prioritas 3 (Tinggi)
Besaran 5-9  → Prioritas 2 (Sedang)
Besaran 1-4  → Prioritas 1 (Rendah)
```

---

## 💻 PENGGUNAAN API/SERVICE

### RiskCalculationService

```php
use App\Services\RiskCalculationService;

$riskService = new RiskCalculationService();

// Calculate risk
$result = $riskService->calculateRisk(
    $levelKemungkinan,  // 1-5
    $levelDampak,       // 1-5
    $kategoriRisikoId   // ID dari risk_settings
);

// Returns:
// [
//     'besaran_risiko' => 15,
//     'keputusan_penanganan' => 'ya',
//     'risk_category' => 'Tinggi',
//     'risk_color' => '#f97316'
// ]

// Calculate priority
$prioritas = $riskService->calculatePriority($besaranRisiko);

// Get recommendation
$recommendation = $riskService->getRecommendation($besaranRisiko, 'negatif');

// Get statistics
$stats = $riskService->getAssetRiskStatistics($assetId);
```

---

## 🎯 WORKFLOW PENILAIAN RISIKO

### Untuk Admin Dinas/OPD:

1. **Buat/Edit Aset** → Akses form create/edit asset barang
2. **Isi Data Aset** → Lengkapi informasi aset seperti biasa
3. **Scroll ke "Penilaian Risiko SPBE"** → Bagian form risiko otomatis muncul
4. **Tambah Risiko** → Klik tombol "Tambah Risiko"
5. **Isi Form Risiko:**
   - Pilih Jenis Risiko (Positif/Negatif)
   - Pilih Kategori Risiko
   - Deskripsi Kejadian Risiko
   - Isi Penyebab & Dampak (opsional)
   - Pilih Area Dampak (opsional)
   - **Pilih Level Kemungkinan** (1-5)
   - **Pilih Level Dampak** (1-5)
6. **Lihat Hasil Kalkulasi Real-time:**
   - Besaran Risiko (otomatis)
   - Kategori Risiko (otomatis)
   - Keputusan Penanganan (otomatis)
7. **Isi Rencana Penanganan** (jika keputusan = "ya")
8. **Simpan Aset** → Risiko ikut tersimpan otomatis

### Untuk Diskominfo:

1. **Inisialisasi** → Jalankan initialize untuk data default
2. **Konfigurasi Kategori Risiko:**
   - Tambah/Edit kategori risiko
   - Set **Selera Risiko Minimum** untuk setiap kategori
3. **Konfigurasi Matriks Risiko:**
   - Akses menu "Matriks Risiko"
   - Edit nilai besaran risiko untuk kombinasi level tertentu
   - Simpan perubahan
4. **Monitor** → Lihat penilaian risiko di semua aset

---

## 🔍 TESTING

### Test Case 1: Inisialisasi Data Default
```bash
# Login sebagai diskominfo
# Akses /diskominfo/risk-settings/initialize
# Verifikasi data default ter-create
```

### Test Case 2: CRUD Konfigurasi Risiko
```bash
# Login sebagai diskominfo
# Create kategori risiko baru dengan selera risiko min = 10
# Edit area dampak
# Delete level yang tidak terpakai
```

### Test Case 3: Penilaian Risiko pada Aset
```bash
# Login sebagai admin dinas
# Create aset baru
# Tambah 2 risiko:
#   - Risiko 1: Kemungkinan=5, Dampak=4 (Besaran=20, Sangat Tinggi)
#   - Risiko 2: Kemungkinan=2, Dampak=2 (Besaran=4, Rendah)
# Verifikasi keputusan penanganan sesuai selera risiko
```

### Test Case 4: Update Risiko
```bash
# Login sebagai admin dinas
# Edit aset yang sudah ada risiko
# Update level kemungkinan dari 3 ke 5
# Verifikasi besaran risiko otomatis update
# Tambah risiko baru
# Hapus risiko lama (tidak submit id)
```

---

## 📝 CATATAN PENTING

### ⚠️ Middleware & Authorization
Pastikan middleware `role:diskominfo` sudah terdaftar di `app/Http/Kernel.php`:
```php
protected $routeMiddleware = [
    // ... other middleware
    'role' => \App\Http\Middleware\CheckRole::class,
];
```

### 🎨 Alpine.js Dependency
Form penilaian risiko menggunakan Alpine.js untuk interaktivitas. Pastikan Alpine.js sudah ter-load di layout:
```html
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

### 🔄 Relasi Model Asset
Tambahkan relasi di `app/Models/Asset.php`:
```php
public function risks()
{
    return $this->hasMany(AssetRisk::class);
}
```

---

## 🐛 TROUBLESHOOTING

### Issue: Form risiko tidak muncul
**Solusi:**
- Pastikan variabel `$kategoriRisiko`, `$areaDampak`, `$levelPossibility`, `$levelImpact` sudah di-pass ke view
- Cek include path: `@include('assets.partials.risk_form')`

### Issue: Kalkulasi tidak real-time
**Solusi:**
- Pastikan Alpine.js sudah ter-load
- Buka console browser untuk cek error JavaScript
- Verifikasi attribute `data-selera` pada option kategori risiko

### Issue: Middleware role error
**Solusi:**
- Cek apakah middleware `role` sudah terdaftar
- Verifikasi user sudah memiliki role yang sesuai
- Cek relationship `user->role` sudah benar

---

## 📚 REFERENSI

- **PermenPANRB No. 5/2020** - Pedoman Evaluasi SPBE
- **Laravel 12 Documentation** - https://laravel.com/docs/12.x
- **Alpine.js Documentation** - https://alpinejs.dev/
- **Tailwind CSS** - https://tailwindcss.com/

---

## ✅ CHECKLIST IMPLEMENTASI

- [x] Migrasi database (3 tabel)
- [x] Model dengan relasi
- [x] Service untuk kalkulasi otomatis
- [x] Controller untuk diskominfo (CRUD konfigurasi)
- [x] Controller untuk admin dinas (penilaian risiko)
- [x] Views untuk konfigurasi risiko
- [x] Views untuk matriks risiko
- [x] Form partial untuk penilaian risiko
- [x] Routes dengan middleware
- [x] Inisialisasi data default
- [x] Real-time calculation dengan Alpine.js
- [x] Dokumentasi lengkap

---

## 🎉 SELESAI!

Fitur Manajemen Risiko SPBE sudah siap digunakan. Untuk pertanyaan lebih lanjut, silakan hubungi tim pengembang.

**Author:** Arise Digital Development Team  
**Date:** {{ date('Y-m-d') }}  
**Version:** 1.0.0
