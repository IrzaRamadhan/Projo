# Field Migration Guide

## Fields yang DIHAPUS (Tidak Ada di Database Baru)

### 1. `dinas_id`
**Status:** DIHAPUS dari tabel users, assets, dll
**Pengganti:** 
- Untuk users: Gunakan `unit_kerja_id` (relationship ke UnitKerja)
- Untuk filtering: Filter by `unit_kerja_id` bukan `dinas_id`
**Action Required:**
- Hapus semua query filter `where('dinas_id', ...)`
- Ganti dengan `where('unit_kerja_id', ...)` jika diperlukan
- Hapus validation rule `'dinas_id' => 'required|exists:dinas,id'`
- Hapus dari fillable model

### 2. `created_by` 
**Status:** DIHAPUS dari semua tabel
**Pengganti:** Tidak ada - menggunakan Laravel timestamps saja
**Action Required:**
- Hapus `'created_by' => Auth::id()` atau `'created_by' => $user->id` dari create operations
- Hapus dari fillable model
- Gunakan `created_at` untuk tracking waktu pembuatan

### 3. `updated_by`
**Status:** DIHAPUS dari semua tabel  
**Pengganti:** Tidak ada - menggunakan Laravel timestamps saja
**Action Required:**
- Hapus `'updated_by' => Auth::id()` atau `'updated_by' => $user->id` dari update operations
- Hapus dari fillable model
- Gunakan `updated_at` untuk tracking waktu update

### 4. `avatar`
**Status:** DIHAPUS dari tabel users
**Pengganti:** Field `profile` untuk menyimpan foto profil
**Action Required:**
- Di views, gunakan fallback icon jika profile kosong
- Hapus upload handling untuk `avatar`
- Gunakan `profile` field untuk foto profil

### 5. `email_verified_at`
**Status:** DIHAPUS dari tabel users
**Pengganti:** Field `status` untuk mengatur status user
**Action Required:**
- Hapus email verification logic
- Gunakan field `status` (active/inactive/suspended)

## Fields yang BERUBAH NAMA

### 1. `role->name` → `role->nama`
**Status:** Field di tabel roles menggunakan `nama` bukan `name`
**Action Required:**
- Sudah diperbaiki otomatis dengan script
- Semua `->role->name` sudah menjadi `->role->nama`
- Semua `role?->name` sudah menjadi `role?->nama`

## Fields yang BARU/TETAP

### 1. `unit_kerja_id`
**Tabel:** users, assets
**Purpose:** Foreign key ke tabel unit_kerja (organisational unit)
**Usage:** Digunakan untuk filter per unit kerja

### 2. `profile`
**Tabel:** users
**Type:** string (path ke file foto)
**Purpose:** Menyimpan path foto profil user

### 3. `status`
**Tabel:** users, assets, faq_bantuan, dll
**Type:** enum/string
**Purpose:** Status record (active/inactive/pending/verified/dll)

## Migration Notes

### Tabel Users
**Fields:** id, name, username, email, password, profile, alamat, unit_kerja_id, role_id, status, remember_token, timestamps

**TIDAK ADA:**
- dinas_id
- created_by
- updated_by  
- avatar
- email_verified_at
- google_id
- verification_token
- verification_expires_at
- is_verified

### Tabel Assets
**Fields:** id, kode, nama, tanggal_perolehan, status, lokasi_id, user_id, unit_kerja_id, timestamps

**Relationships:**
- unitKerja() → belongsTo(UnitKerja)
- user() → belongsTo(User) # penanggung jawab

### Tabel Roles  
**Fields:** id, nama, timestamps

**IMPORTANT:** Menggunakan field `nama` bukan `name`!

## Rekomendasi Perubahan

1. **Controllers:** Hapus semua assign created_by dan updated_by
2. **Models:** Hapus dari fillable array
3. **Validation:** Hapus rules untuk field yang dihapus
4. **Views:** Update untuk menggunakan field baru
5. **Seeders:** Sudah updated dengan field baru
