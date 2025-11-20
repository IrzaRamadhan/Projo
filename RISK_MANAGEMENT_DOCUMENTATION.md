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
├── RiskMatrixConfig.php (Updated dengan metode static untuk matriks 5x5)
├── AssetRisk.php
└── RiskAssessment.php (NEW - Model terpisah untuk penilaian risiko)
```

### 3. **Services**
```
app/Services/
└── RiskCalculationService.php
```

### 4. **Controllers**
```
app/Http/Controllers/
├── Diskominfo/
│   ├── RiskSettingController.php
│   └── RiskAssessmentController.php (NEW - Untuk manajemen penilaian risiko)
└── Admin/
    └── AssetBarangController.php (MODIFIED)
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
├── risk_assessments/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── show.blade.php
├── risk_settings/
│   └── matrix.blade.php (Read-only untuk non-diskominfo)
└── assets/partials/
    └── risk_form.blade.php
```

### 7. **Seeders**
```
database/seeders/
└── RiskManagementSeeder.php (Updated dengan matriks 5x5 standar)
```

### 8. **API Routes**
```
routes/api.php (Added risk matrix endpoint)
```

---

## 🚀 CARA INSTALASI

### Step 1: Jalankan Migrasi Database
```bash
php artisan migrate
```

### Step 2: Seed Data Default (Recommended)
Jalankan seeder untuk mengisi data default dengan matriks 5x5 standar:
```bash
php artisan db:seed --class=RiskManagementSeeder
```

Data yang akan di-seed:
- **4 Kategori Risiko** dengan selera risiko minimum
- **5 Area Dampak**
- **5 Level Kemungkinan** (dengan deskripsi probabilitas)
- **5 Level Dampak** (dengan deskripsi signifikansi)
- **25 Konfigurasi Matriks Risiko** (5×5) sesuai standar ISO 31000

**ATAU** gunakan cara lama (via web interface):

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
- **Level Kemungkinan**: 1-5 (Hampir Tidak Terjadi hingga Hampir Pasti Terjadi)
- **Level Dampak**: 1-5 (Tidak Signifikan hingga Sangat Signifikan)
- **Matriks Risiko**: 25 kombinasi (5×5) sesuai standar ISO 31000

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
/risk-assessments                            // View All Risk Assessments
/risk-assessments/{id}                       // View Risk Assessment Detail
```

### 2. **Role: `admin dinas` / `opd`**
**Hak Akses:**
- ✅ Melakukan Penilaian Risiko pada Aset (saat create/edit aset)
- ✅ Update status penanganan risiko
- ❌ TIDAK BISA mengubah konfigurasi risiko

**Routes yang dapat diakses:**
```php
/asset-barang/create                         // Include risk assessment form
/asset-barang/{id}/edit                      // Include risk assessment form
/risk-assessments                            // View Risk Assessments (filtered by dinas)
/risk-assessments/create                     // Create New Risk Assessment
/risk-assessments/{id}                       // View Risk Assessment Detail
/risk-settings/matrix                        // View Matrix (Read-only)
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
| risk_category | string | Kategori: Sangat Rendah, Rendah, Sedang, Tinggi, Sangat Tinggi |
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

Sistem menggunakan **matriks risiko 5×5 standar** sesuai ISO 31000:

```
Matriks Risiko 5×5:
Kemungkinan | Dampak 1 | Dampak 2 | Dampak 3 | Dampak 4 | Dampak 5
------------|----------|----------|----------|----------|----------
     5      |    9     |    15    |    18    |    23    |    25
     4      |    6     |    12    |    16    |    19    |    24
     3      |    4     |    10    |    14    |    17    |    22
     2      |    2     |     7    |    11    |    13    |    21
     1      |    1     |     3    |     5    |     8    |    20

Besaran Risiko = Nilai dari matriks berdasarkan level kemungkinan dan dampak
Range: 1-25
```

**Kategori Risiko berdasarkan Besaran:**
- 1-5: Sangat Rendah (🔵 Biru - #93c5fd)
- 6-10: Rendah (🟢 Hijau - #86efac)
- 11-15: Sedang (🟡 Kuning - #fde047)
- 16-20: Tinggi (🟠 Jingga - #fdba74)
- 21-25: Sangat Tinggi (🔴 Merah - #f87171)

**Level Kemungkinan:**
1. Hampir Tidak Terjadi (< 10%)
2. Jarang Terjadi (10-30%)
3. Kadang-Kadang Terjadi (30-50%)
4. Sering Terjadi (50-80%)
5. Hampir Pasti Terjadi (> 80%)

**Level Dampak:**
1. Tidak Signifikan
2. Kurang Signifikan
3. Cukup Signifikan
4. Signifikan
5. Sangat Signifikan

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
Besaran 21-25 → Prioritas 5 (Sangat Tinggi - Segera)
Besaran 16-20 → Prioritas 4 (Tinggi - Perlu Tindakan Cepat)
Besaran 11-15 → Prioritas 3 (Sedang - Perlu Diperhatikan)
Besaran 6-10  → Prioritas 2 (Rendah - Pantau)
Besaran 1-5   → Prioritas 1 (Sangat Rendah - Terima)
```

---

## 💻 PENGGUNAAN API/SERVICE

### RiskCalculationService

```php
use App\Services\RiskCalculationService;

$riskService = new RiskCalculationService();

// Calculate risk menggunakan matriks 5x5 standar
$result = $riskService->calculateRisk(
    $levelKemungkinan,  // 1-5
    $levelDampak,       // 1-5
    $kategoriRisikoId   // ID dari risk_settings
);

// Returns:
// [
//     'besaran_risiko' => 15,      // Dari matriks, bukan perkalian
//     'keputusan_penanganan' => 'ya',
//     'risk_category' => 'Sedang', // Berdasarkan range baru
//     'risk_color' => '#fde047'    // Kuning untuk Sedang
// ]

// Calculate priority
$prioritas = $riskService->calculatePriority($besaranRisiko);

// Get recommendation
$recommendation = $riskService->getRecommendation($besaranRisiko, 'negatif');

// Get statistics
$stats = $riskService->getAssetRiskStatistics($assetId);
```

### RiskMatrixConfig Model

```php
use App\Models\RiskMatrixConfig;

// Mendapatkan besaran risiko dari matriks 5x5
$besaran = RiskMatrixConfig::getBesaranRisiko($possibility, $impact);
// Contoh: getBesaranRisiko(3, 4) = 17 (bukan 12)

// Mendapatkan kategori risiko
$kategori = RiskMatrixConfig::getRiskCategory($besaran);
// Contoh: getRiskCategory(17) = "Tinggi"

// Mendapatkan kode warna
$color = RiskMatrixConfig::getColorCode($besaran);
// Contoh: getColorCode(17) = "#fdba74"

// Mendapatkan seluruh matriks dalam bentuk grid
$matrix = RiskMatrixConfig::getMatrixGrid();
// Returns array 5x5 dengan semua nilai besaran
```

### API Endpoint untuk Matriks Risiko

```php
// GET /api/risk-matrix/{possibility}/{impact}
// Response:
{
    "besaran_risiko": 17,
    "kategori": "Tinggi",
    "color": "#fdba74"
}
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
#   - Risiko 1: Kemungkinan=5, Dampak=5 (Besaran=25, Sangat Tinggi)
#   - Risiko 2: Kemungkinan=1, Dampak=2 (Besaran=3, Sangat Rendah)
# Verifikasi:
#   - Besaran risiko sesuai matriks (bukan perkalian sederhana)
#   - Kategori otomatis: Sangat Tinggi dan Sangat Rendah
#   - Keputusan penanganan sesuai selera risiko
```

### Test Case 4: Update Risiko
```bash
# Login sebagai admin dinas
# Edit aset yang sudah ada risiko
# Update level kemungkinan dari 2 ke 4
# Verifikasi:
#   - Besaran risiko otomatis update dari matriks
#   - Kategori risiko berubah sesuai besaran baru
#   - Real-time calculation berjalan dengan baik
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

## ⚡ PERUBAHAN PENTING (Breaking Changes)

### Update v1.1.0 - Matriks Risiko Standar ISO 31000

**Tanggal:** 20 November 2024

#### Perubahan Utama:

1. **Perhitungan Besaran Risiko**
   - ❌ **Lama:** `Besaran = Kemungkinan × Dampak` (perkalian sederhana)
   - ✅ **Baru:** Menggunakan matriks 5×5 standar ISO 31000
   - Contoh: Kemungkinan 3 × Dampak 4
     - Lama: 3 × 4 = 12 (Tinggi)
     - Baru: Dari matriks = 17 (Tinggi)

2. **Kategori Risiko**
   - ❌ **Lama:** 4 kategori (Rendah, Sedang, Tinggi, Sangat Tinggi)
   - ✅ **Baru:** 5 kategori (Sangat Rendah, Rendah, Sedang, Tinggi, Sangat Tinggi)
   
   Range baru:
   - Sangat Rendah: 1-5 (🔵 Biru)
   - Rendah: 6-10 (🟢 Hijau)
   - Sedang: 11-15 (🟡 Kuning)
   - Tinggi: 16-20 (🟠 Jingga)
   - Sangat Tinggi: 21-25 (🔴 Merah)

3. **Level Deskripsi**
   - Level Kemungkinan dan Dampak sekarang memiliki deskripsi yang lebih spesifik
   - Mengikuti standar probabilitas dan signifikansi

#### File yang Diperbarui:
- `app/Models/RiskMatrixConfig.php` - Menambah metode `getBesaranRisiko()`, `getRiskCategory()`, `getColorCode()`
- `app/Models/RiskAssessment.php` - Update accessor untuk badge kategori risiko
- `app/Http/Controllers/Diskominfo/RiskAssessmentController.php` - Gunakan matriks untuk perhitungan
- `database/seeders/RiskManagementSeeder.php` - Update data seeder dengan matriks standar
- `resources/views/diskominfo/risk_settings/matrix.blade.php` - Update visualisasi matriks
- `resources/views/risk_settings/matrix.blade.php` - Tambah view read-only
- `resources/views/assets/partials/risk_form.blade.php` - Update JavaScript calculation
- `resources/views/risk_assessments/create.blade.php` - Update dengan async API call
- `routes/api.php` - Tambah endpoint `/api/risk-matrix/{possibility}/{impact}`

#### Migration Path:

**Untuk project yang sudah ada:**

1. Backup database terlebih dahulu
2. Jalankan seeder ulang:
   ```bash
   php artisan db:seed --class=RiskManagementSeeder
   ```
3. Data yang sudah ada akan tetap kompatibel karena:
   - Tabel struktur tidak berubah
   - Hanya metode kalkulasi yang diupdate
   - Besaran risiko existing masih valid

**Untuk project baru:**
Langsung jalankan migrasi dan seeder seperti biasa.

---

## 📚 REFERENSI

- **PermenPANRB No. 5/2020** - Pedoman Evaluasi SPBE
- **ISO 31000:2018** - Risk Management Guidelines
- **Laravel 11 Documentation** - https://laravel.com/docs/11.x
- **Alpine.js Documentation** - https://alpinejs.dev/
- **Tailwind CSS** - https://tailwindcss.com/

---

## ✅ CHECKLIST IMPLEMENTASI

- [x] Migrasi database (3 tabel)
- [x] Model dengan relasi
- [x] Service untuk kalkulasi otomatis
- [x] Controller untuk diskominfo (CRUD konfigurasi)
- [x] Controller untuk admin dinas (penilaian risiko)
- [x] Controller untuk RiskAssessment (manajemen terpisah)
- [x] Views untuk konfigurasi risiko
- [x] Views untuk matriks risiko (editable & read-only)
- [x] Views untuk risk assessments (index, create, show)
- [x] Form partial untuk penilaian risiko
- [x] Routes dengan middleware
- [x] Inisialisasi data default via seeder
- [x] Real-time calculation dengan Alpine.js & API
- [x] Implementasi matriks 5x5 standar ISO 31000
- [x] API endpoint untuk risk matrix
- [x] Dokumentasi lengkap dengan breaking changes

---

## 🎉 SELESAI!

Fitur Manajemen Risiko SPBE sudah siap digunakan. Untuk pertanyaan lebih lanjut, silakan hubungi tim pengembang.

**Author:** Arise Digital Development Team  
**Date:** 20 November 2024  
**Version:** 1.1.0  
**Last Updated:** Implementasi Matriks Risiko 5×5 Standar ISO 31000
