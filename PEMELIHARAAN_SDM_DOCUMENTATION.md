# Sistem Pemeliharaan Asset SDM

## Overview
Sistem pemeliharaan asset SDM yang memungkinkan pemeliharaan data SDM secara berkala (1 tahun sekali) dengan pengelolaan sertifikat kompetensi.

## Fitur Utama

### 1. Jadwal Pemeliharaan Tahunan
- Setiap asset SDM memiliki jadwal pemeliharaan 1 tahun sekali
- Tracking tanggal maintenance terakhir dan berikutnya
- Filter untuk melihat SDM yang perlu maintenance segera

### 2. Update Data Asset SDM
- Update NIP, Jabatan, dan Catatan
- Otomatis update tanggal maintenance saat data diupdate

### 3. Manajemen Sertifikat Kompetensi
- Upload sertifikat berdasarkan kompetensi
- Kompetensi merupakan master data (28 jenis kompetensi default)
- Setiap SDM bisa memiliki banyak sertifikat
- Setiap sertifikat terkait dengan 1 kompetensi
- Upload file max 2MB (PDF, DOC, DOCX, JPG, JPEG, PNG)
- Download dan hapus sertifikat

### 4. Master Data Kompetensi
28 jenis kompetensi meliputi:
- Kompetensi Teknis IT (10 jenis)
- Kompetensi Manajerial (4 jenis)
- Kompetensi Administrasi (3 jenis)
- Kompetensi Soft Skills (3 jenis)
- Kompetensi Khusus Pemerintahan (4 jenis)
- Kompetensi Lainnya (4 jenis)

## Access Control

### Role yang dapat mengakses:
1. **OPD Dinas Terkait** - Hanya SDM dari dinas sendiri
2. **Admin Dinas (Verifikator)** - Semua SDM
3. **Diskominfo** - Semua SDM

### Role yang TIDAK dapat mengakses:
- Auditor (hanya audit, tidak maintenance)
- Role lainnya

## Routes

```
GET  /sdm/maintenance                                    - List asset SDM
GET  /sdm/maintenance/{assetSdm}                        - Form pemeliharaan
PUT  /sdm/maintenance/{assetSdm}/update-data            - Update data SDM
POST /sdm/maintenance/{assetSdm}/sertifikat             - Upload sertifikat
GET  /sdm/maintenance/{assetSdm}/sertifikat/{id}/download - Download sertifikat
DELETE /sdm/maintenance/{assetSdm}/sertifikat/{id}      - Hapus sertifikat
```

## Database Schema

### Tabel: kompetensis (Master Data)
```
id          - Primary Key
nama        - Nama kompetensi (unique)
deskripsi   - Deskripsi kompetensi
timestamps
```

### Tabel: asset_sdm_sertifikats
```
id              - Primary Key
asset_sdm_id    - FK ke asset_sdms
kompetensi_id   - FK ke kompetensis
nama            - Nama sertifikat
lampiran        - Path file sertifikat
timestamps
```

### Perubahan di asset_sdms
```
last_maintenance_date       - Tanggal maintenance terakhir
next_maintenance_date       - Tanggal maintenance berikutnya (auto +1 tahun)
```

## Models

1. **Kompetensi** (`App\Models\Kompetensi`)
   - Relasi: hasMany ke AssetSdmSertifikat

2. **AssetSdmSertifikat** (`App\Models\AssetSdmSertifikat`)
   - Relasi: belongsTo ke AssetSdm
   - Relasi: belongsTo ke Kompetensi
   - Auto delete file saat record dihapus

3. **AssetSdm** (`App\Models\AssetSdm`)
   - Relasi: hasMany ke AssetSdmSertifikat
   - Method: needsMaintenance() - cek apakah perlu maintenance

## Controller

**AssetSdmMaintenanceController** (`App\Http\Controllers\Admin\AssetSdmMaintenanceController`)

Methods:
- `index()` - List asset SDM dengan filter
- `show($id)` - Form pemeliharaan
- `updateData($id)` - Update data SDM + tandai maintenance
- `uploadSertifikat($id)` - Upload sertifikat baru
- `deleteSertifikat($assetSdmId, $sertifikatId)` - Hapus sertifikat
- `downloadSertifikat($assetSdmId, $sertifikatId)` - Download file

## Views

1. **index.blade.php** - Daftar asset SDM dengan status maintenance
2. **show.blade.php** - Form pemeliharaan & manajemen sertifikat

## Seeder

**KompetensiSeeder** - Insert 28 jenis kompetensi default

## Installation

1. Jalankan migration:
```bash
php artisan migrate
```

2. Jalankan seeder:
```bash
php artisan db:seed --class=KompetensiSeeder
```

3. Pastikan storage link sudah dibuat:
```bash
php artisan storage:link
```

## Workflow

1. User dengan role yang sesuai mengakses menu "Pemeliharaan SDM"
2. Melihat daftar asset SDM dengan status maintenance
3. Klik tombol "Pemeliharaan" pada SDM yang dipilih
4. Update data SDM (NIP, Jabatan, Catatan)
5. Upload sertifikat kompetensi:
   - Input nama sertifikat
   - Pilih jenis kompetensi dari dropdown
   - Upload file (max 2MB)
6. Sistem otomatis update tanggal maintenance
7. Sertifikat dapat didownload atau dihapus kapan saja

## Menu Navigation

Menu "Pemeliharaan SDM" tersedia di sidebar untuk:
- **Diskominfo** - Menu terpisah
- **Verifikator** - Submenu di bawah Asset SDM
- **OPD** - Menu terpisah (kecuali auditor)

## Validasi

### Update Data SDM
- NIP: nullable, string, max 50
- Jabatan: nullable, string, max 255
- Catatan: nullable, string

### Upload Sertifikat
- Nama: required, string, max 255
- Kompetensi ID: required, exists in kompetensis
- Lampiran: required, file, max 2048 KB, mimes: pdf,doc,docx,jpg,jpeg,png

## Notes

- File sertifikat disimpan di `storage/app/public/sertifikat-sdm/`
- Auto delete file saat record sertifikat dihapus
- Tanggal maintenance otomatis +1 tahun saat update data
- Filter status maintenance: Semua, Perlu Maintenance, Maintenance Segera (3 bulan)
