# DOKUMENTASI IMPLEMENTASI MANAJEMEN RISIKO SPBE

## Overview
Implementasi lengkap fitur Manajemen Risiko SPBE sesuai PermenPANRB No. 5/2020 terintegrasi dengan Manajemen Aset.

## 1. DATABASE SCHEMA

### Tabel Baru dan Modifikasi:

#### A. `risk_settings` (Ditambahkan Kolom)
- `sasaran_spbe_text` (TEXT) - Deskripsi Sasaran SPBE
- `struktur_pelaksana_text` (TEXT) - Pemilik/Koordinator Risiko
- Mempertahankan: `selera_risiko_min` untuk kategori_risiko

#### B. `risk_assessments` (Ditambahkan Kolom PermenPANRB)
- `sasaran_spbe_id` (FK) - Sasaran SPBE terkait
- `jenis_risiko` (ENUM: positif, negatif) - Jenis risiko
- `sistem_pengendalian` (TEXT) - Sistem pengendalian yang ada (WAJIB)
- `kontrol_yang_ada` (TEXT) - Kontrol yang sudah diterapkan saat ini (WAJIB)
- `tingkat_risiko_saat_ini` (ENUM) - sangat rendah, rendah, sedang, tinggi, sangat tinggi (AUTO)
- `pemilik_risiko` (VARCHAR) - Unit/pejabat yang bertanggung jawab atas risiko
- `opsi_penanganan` (ENUM) - mitigasi, transfer, hindari, terima, eskalasi, eksploitasi, peningkatan
- `keputusan_penanganan` (ENUM: ya, tidak) - Berdasarkan selera risiko

#### C. `peraturan_risiko` (Tabel Baru)
- `id` (PK)
- `nama_peraturan` (VARCHAR)
- `amanat` (TEXT)
- `created_by` (FK ke users)
- `timestamps`

#### D. `risk_matrix_configs` (Sudah Ada)
- Matriks 5x5 standar
- `level_possibility`, `level_impact`, `besaran_risiko`, `risk_category`, `color_code`

## 2. MODELS & RELATIONS

### Models Diperbarui/Dibuat:
- `RiskSetting` - Master data risiko dengan kolom SPBE
- `RiskAssessment` - Penilaian risiko dengan kolom PermenPANRB & scoping berdasarkan role
- `RiskMatrixConfig` - Konfigurasi matriks 5x5
- `PeraturanRisiko` - Daftar peraturan

### Relasi Penting:
```php
RiskAssessment belongsTo:
- AssetBarang (asset_id)
- RiskSetting (sasaran_spbe_id)
- Dinas (dinas_id)
- User (user_id, pic_id)
```

## 3. SERVICES

### RiskCalculationService.php

#### Method Utama:
1. **`calculateRisk($possibility, $impact, $kategoriId)`**
   - Menghitung besaran risiko dari matriks
   - Menentukan kategori dan warna
   - Menentukan tingkat risiko saat ini (sangat rendah s.d sangat tinggi)
   - Memanggil checkRiskAppetite untuk keputusan penanganan
   - Return: `['besaran_risiko', 'risk_category', 'color_code', 'keputusan_penanganan', 'tingkat_risiko_saat_ini']`

2. **`determineTingkatRisiko($besaranRisiko)`**
   - Menentukan tingkat risiko saat ini berdasarkan besaran
   - Mapping: 20-25 => sangat tinggi, 15-19 => tinggi, 10-14 => sedang, 5-9 => rendah, 1-4 => sangat rendah
   - Return: string enum tingkat risiko

2. **`checkRiskAppetite($besaranRisiko, $kategoriId)`**
   - Mengecek terhadap selera_risiko_min di kategori
   - Return: 'ya' atau 'tidak'

3. **`getRecommendedOptions($jenisRisiko, $besaranRisiko)`**
   - Memberikan opsi penanganan berdasarkan jenis risiko

4. **`validateRiskAssessment($data)`**
   - Validasi kelengkapan data penilaian

5. **`calculateRiskStatistics($assessments)`**
   - Statistik untuk dashboard

## 4. CONTROLLERS

### A. RiskSettingController (Diskominfo Only)
**Route Prefix:** `/diskominfo/risk-settings`

**Methods:**
- CRUD untuk risk_settings
- `matrix()` - Tampilan matriks 5x5
- `updateMatrix()` - Update konfigurasi matriks
- `peraturanIndex()` - List peraturan
- `peraturanCreate/Store/Edit/Update/Destroy()` - CRUD peraturan
- `initialize()` - Inisialisasi data default

**Middleware:** `auth, role:diskominfo`

### B. RiskAssessmentController
**Route Prefix:** `/risk-assessments`

**Methods:**
- `index()` - List dengan query scoping berdasarkan role
- `create()` - Form penilaian baru
- `store()` - Simpan dengan auto-calculate
- `show()` - Detail penilaian
- `edit()` - Form edit
- `update()` - Update dengan re-calculate
- `destroy()` - Hapus (diskominfo only)
- `calculateRisk()` - API endpoint untuk real-time calculation

**Query Scoping:**
- Diskominfo/Auditor: Lihat semua
- Admin Dinas/OPD: Hanya data dinas sendiri

**Middleware:** `auth, check.role:diskominfo,opd,admin dinas`

## 5. ROUTES

### Web Routes (risk-management.php):
```php
// Diskominfo - Full CRUD
/diskominfo/risk-settings/* (index, create, store, edit, update, destroy)
/diskominfo/risk-settings/matrix (view & update)
/diskominfo/risk-settings/peraturan/* (CRUD)
/diskominfo/risk-settings/initialize

// Admin Dinas, OPD, Auditor - Read Only
/risk-settings (index, matrix)

// Risk Assessments
/risk-assessments/* (index, create, store, show, edit, update)
/risk-assessments/{id} [DELETE] (diskominfo only)
```

### API Routes (api.php):
```php
POST /api/risk-assessments/calculate
- Real-time risk calculation
- Requires: level_kemungkinan, level_dampak, kategori_id
- Returns: besaran_risiko, risk_category, color_code, keputusan_penanganan
```

## 6. VIEWS

### A. Form Partial (`assets/partials/risk_assessment_form.blade.php`)
**3 Bagian Utama:**

1. **Identifikasi Risiko**
   - Asset terkait
   - Sasaran SPBE
   - Jenis risiko (positif/negatif)
   - Judul & deskripsi

2. **Analisis Risiko**
   - Kategori risiko
   - Area dampak
   - Level kemungkinan & dampak
   - **Real-time calculation** menggunakan Alpine.js
   - Display hasil: besaran, kategori, keputusan
   - Penyebab, dampak, sistem pengendalian (WAJIB)

3. **Penanganan Risiko** (conditional: jika keputusan = 'ya')
   - Opsi penanganan (dynamic based on jenis_risiko)
   - PIC
   - Rencana tindak lanjut
   - Target tanggal
   - Status

**JavaScript Integration:**
- Alpine.js untuk reactive form
- Fetch API ke `/api/risk-assessments/calculate`
- Real-time update hasil kalkulasi

### B. Diskominfo Views
- `diskominfo/risk_settings/index.blade.php` - Dashboard pengaturan
- `diskominfo/risk_settings/matrix.blade.php` - Matriks 5x5 interaktif
- `diskominfo/risk_settings/peraturan/index.blade.php` - List peraturan
- `diskominfo/risk_settings/peraturan/create.blade.php` - Form tambah
- `diskominfo/risk_settings/peraturan/edit.blade.php` - Form edit

### C. Matrix View Features:
- Tabel 5x5 dengan warna sesuai kategori
- Hover effect untuk highlight
- Legenda kategori risiko
- Panduan membaca matriks

## 7. WORKFLOW PENILAIAN RISIKO

### Step-by-step:
1. **User (Admin Dinas/OPD) akses form penilaian**
   - Pilih aset (optional)
   - Tentukan jenis risiko
   - Isi identifikasi

2. **Pilih Level Kemungkinan & Dampak**
   - Real-time calculation via API
   - Tampilan otomatis: besaran, kategori, keputusan

3. **Isi Analisis**
   - Penyebab & dampak
   - Sistem pengendalian (wajib)

4. **Jika keputusan = 'ya', isi Penanganan**
   - Pilih opsi penanganan
   - Assign PIC
   - Buat rencana & target

5. **Submit**
   - Auto-calculate besaran & keputusan
   - Save ke database
   - Redirect ke detail

### Auto-Calculation Logic:
```
1. Get level_kemungkinan.value & level_dampak.value
2. Lookup RiskMatrixConfig::getBesaranRisiko(p, i)
3. Get category & color from matrix
4. Check kategori_risiko.selera_risiko_min
5. If besaran >= selera_min → 'ya', else 'tidak'
```

## 8. RBAC (Role-Based Access Control)

| Role          | Penetapan Konteks | Penilaian Risiko | Lihat Semua Data |
|---------------|-------------------|------------------|------------------|
| Diskominfo    | ✅ Full CRUD      | ✅ Full CRUD     | ✅ Yes           |
| Admin Dinas   | ❌ Read Only      | ✅ Create/Edit   | ❌ Dinas sendiri |
| OPD           | ❌ Read Only      | ✅ Create/Edit   | ❌ Dinas sendiri |
| Auditor       | ❌ Read Only      | ❌ View Only     | ✅ Yes           |

## 9. VALIDASI & BUSINESS RULES

### Kolom Wajib:
- **Identifikasi:** jenis_risiko, judul_risiko, deskripsi_risiko
- **Analisis:** level_kemungkinan, level_dampak, kategori_risiko, penyebab, dampak, sistem_pengendalian, kontrol_yang_ada
- **Penanganan (jika keputusan='ya'):** opsi_penanganan, rencana_tindak_lanjut, pic_id, target_date

### Field Tambahan PermenPANRB No. 5/2020:
- **kontrol_yang_ada** (TEXT, WAJIB) - Kontrol yang sudah diterapkan untuk mengelola risiko ini
- **tingkat_risiko_saat_ini** (ENUM, AUTO) - Tingkat risiko hasil assessment (sangat rendah s.d sangat tinggi)
- **pemilik_risiko** (VARCHAR, OPTIONAL) - Unit/pejabat yang bertanggung jawab atas risiko (bisa berbeda dengan PIC penanganan)

### Selera Risiko:
- Ditentukan per kategori_risiko
- Jika besaran ≥ selera_risiko_min → perlu ditangani
- Default: besaran ≥ 11 (Sedang ke atas)

## 10. TESTING & DEPLOYMENT

### Migration Order:
```bash
php artisan migrate
# Akan run:
# 1. add_spbe_columns_to_risk_settings_table
# 2. create_peraturan_risiko_table
# 3. update_risk_assessments_table_add_permenpanrb_columns
```

### Inisialisasi Data Default:
```bash
GET /diskominfo/risk-settings/initialize
```
Akan create:
- Default kategori risiko (Strategis, Operasional, dll)
- Default area dampak
- Level 1-5 untuk kemungkinan & dampak
- Matriks 5x5

### Recommended Next Steps:
1. Test API endpoint calculation
2. Test form dengan real-time calculation
3. Verify RBAC untuk setiap role
4. Seed data peraturan risiko
5. Training untuk user

## 11. INTEGRASI DENGAN ASET

### Di AssetBarangController:
Saat create/update aset, user dapat langsung:
- Mengisi penilaian risiko
- Form menggunakan partial yang sama
- Auto-link ke asset_id

### Di Asset Detail View:
- Tab "Risiko" untuk lihat semua penilaian terkait aset
- Summary statistik risiko
- Link ke create new assessment

## 12. API ENDPOINTS

### Calculate Risk (Real-time)
```http
POST /api/risk-assessments/calculate
Authorization: Bearer {token}
Content-Type: application/json

{
  "level_kemungkinan": 3,
  "level_dampak": 4,
  "kategori_id": 1
}

Response:
{
  "success": true,
  "data": {
    "besaran_risiko": 12,
    "risk_category": "Sedang",
    "color_code": "#fde047",
    "keputusan_penanganan": "ya"
  }
}
```

## 13. FRONTEND REQUIREMENTS

### Required Libraries:
- Alpine.js (for reactive form)
- Bootstrap 5 (UI components)
- Bootstrap Icons

### JavaScript Functions:
```javascript
riskAssessmentForm() {
  - init()
  - calculateRisk() // Fetch API call
  - Dynamic form sections
  - Real-time result display
}
```

---

## STATUS IMPLEMENTASI

✅ **COMPLETED:**
1. Migration & Models
2. Service Layer (RiskCalculationService)
3. Controllers (RiskSettingController, RiskAssessmentController)
4. Routes (Web & API)
5. Views (Form Partial, Matrix, Peraturan)
6. Real-time Calculation API
7. RBAC Implementation

⚠️ **CATATAN:**
- View untuk index/show/create/edit risk_assessments perlu dibuat menggunakan form partial
- Integration dengan AssetBarangController dapat dilakukan secara incremental
- Testing menyeluruh untuk semua role diperlukan

---

**Dibuat:** 20 November 2025  
**Versi:** 1.0  
**Framework:** Laravel 11  
**Database:** MySQL
