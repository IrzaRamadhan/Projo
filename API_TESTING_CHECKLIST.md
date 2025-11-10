# 📋 API Testing Checklist

## Persiapan

- [ ] Database sudah di-migrate dan di-seed
  ```bash
  php artisan migrate:fresh --seed
  ```

- [ ] Server development berjalan
  ```bash
  php artisan serve
  ```

- [ ] Swagger UI dapat diakses
  - URL: http://localhost:8000/api/documentation
  - Halaman muncul tanpa error
  - Semua endpoints terlihat

---

## Authentication Testing

### Login
- [ ] **POST /api/login** dengan diskominfo@example.com
  - Response 200
  - Dapat `access_token`
  - Token type: `bearer`

- [ ] **POST /api/login** dengan opd@dinkominfo.go.id
  - Response 200
  - Dapat `access_token`

- [ ] **POST /api/login** dengan password salah
  - Response 401
  - Error message jelas

### Token Authorization di Swagger
- [ ] Click tombol "Authorize"
- [ ] Paste token dengan format: `Bearer {token}`
- [ ] Status berubah menjadi "Authorized"

### User Info
- [ ] **GET /api/me** (dengan token)
  - Response 200
  - Data user lengkap
  - Role dan dinas muncul

---

## Public Endpoints (Tanpa Auth)

### Vendors
- [ ] **GET /api/vendors**
  - Response 200
  - Total 20 vendors
  - Data: PT Dell Indonesia, PT HP Indonesia, dll
  - Pagination bekerja

- [ ] **GET /api/vendors?search=Dell**
  - Response 200
  - Filter bekerja
  - Hanya vendor dengan "Dell" yang muncul

- [ ] **GET /api/vendors?per_page=5**
  - Response 200
  - Hanya 5 items per page

- [ ] **GET /api/vendors/1**
  - Response 200
  - Detail: PT Dell Indonesia

- [ ] **GET /api/vendors/999** (ID tidak ada)
  - Response 404

### Lokasi
- [ ] **GET /api/lokasi**
  - Response 200
  - Total 18 lokasi
  - Data: Lantai 1 - Ruang Utama, dll

- [ ] **GET /api/lokasi?search=Lantai 1**
  - Response 200
  - Filter bekerja

- [ ] **GET /api/lokasi/1**
  - Response 200
  - Detail: Lantai 1 - Ruang Utama
  - Latitude & longitude ada

### Roles
- [ ] **GET /api/roles**
  - Response 200
  - Total 8 roles
  - Data: diskominfo, opd, verificator, dll

- [ ] **GET /api/roles/1**
  - Response 200
  - Detail: diskominfo

### Dinas
- [ ] **GET /api/dinas**
  - Response 200
  - Total 20 dinas
  - Dinas Komunikasi dan Informatika ada

- [ ] **GET /api/dinas/7**
  - Response 200
  - Detail: Dinas Komunikasi dan Informatika

### Unit Kerja
- [ ] **GET /api/unit-kerja**
  - Response 200
  - Data dengan relasi dinas

- [ ] **GET /api/unit-kerja/{id}**
  - Response 200
  - Relasi dinas muncul

### Sub Kategori
- [ ] **GET /api/sub-kategori**
  - Response 200
  - Total 20 sub-kategori
  - Data: Server, Laptop, Printer, dll

- [ ] **GET /api/sub-kategori/by-kategori/ti**
  - Response 200
  - Hanya sub-kategori TI

- [ ] **GET /api/sub-kategori/by-kategori/non-ti**
  - Response 200
  - Hanya sub-kategori Non-TI

---

## Protected Endpoints - Assets (Perlu Token)

### List & Detail
- [ ] **GET /api/assets** (tanpa token)
  - Response 401 Unauthorized

- [ ] **GET /api/assets** (dengan token)
  - Response 200
  - Total 11 assets (7 barang + 4 SDM)
  - Relasi lengkap (lokasi, dinas, dll)

- [ ] **GET /api/assets?kategori=ti**
  - Response 200
  - Hanya asset TI

- [ ] **GET /api/assets?status=aktif**
  - Response 200
  - Hanya asset aktif

- [ ] **GET /api/assets/1**
  - Response 200
  - Detail lengkap dengan relasi

### Create Asset
- [ ] **POST /api/assets** (tanpa token)
  - Response 401

- [ ] **POST /api/assets** (dengan data lengkap)
  ```json
  {
    "nama_asset": "Test Asset Swagger",
    "kategori": "ti",
    "jenis_asset": "barang",
    "lokasi_id": 1,
    "dinas_id": 7,
    "tanggal_pemeliharaan": "2025-11-10",
    "periode_pemeliharaan": "6",
    "status": "pending"
  }
  ```
  - Response 201
  - Data tersimpan

- [ ] **POST /api/assets** (tanpa required field)
  - Response 422
  - Validation error jelas

### Update Asset
- [ ] **PUT /api/assets/{id}** (dengan data valid)
  - Response 200
  - Data ter-update

### Delete Asset
- [ ] **DELETE /api/assets/{id}**
  - Response 200
  - Status berubah jadi "akan-dihapus" (soft delete)

### Approve/Reject (untuk Verificator)
- [ ] Login sebagai verificator
- [ ] **POST /api/assets/{id}/approve**
  - Response 200
  - Status verifikasi: disetujui
  - Status asset: aktif

- [ ] **POST /api/assets/{id}/reject**
  - Response 200
  - Status verifikasi: ditolak

---

## Protected Endpoints - Vendors Admin

- [ ] **POST /api/vendors-admin** (tanpa token)
  - Response 401

- [ ] **POST /api/vendors-admin**
  ```json
  {
    "nama": "PT Test Vendor Swagger"
  }
  ```
  - Response 201
  - Data tersimpan

- [ ] **PUT /api/vendors-admin/{id}**
  ```json
  {
    "nama": "PT Test Updated"
  }
  ```
  - Response 200
  - Data ter-update

- [ ] **DELETE /api/vendors-admin/{id}**
  - Response 200
  - Data terhapus

---

## Protected Endpoints - Lokasi Admin

- [ ] **POST /api/lokasi-admin**
  ```json
  {
    "nama": "Lantai 4 - Test",
    "alamat": "Gedung A, Lantai 4",
    "latitude": -6.202000,
    "longitude": 106.818400
  }
  ```
  - Response 201

- [ ] **PUT /api/lokasi-admin/{id}**
  - Response 200

- [ ] **DELETE /api/lokasi-admin/{id}**
  - Response 200

---

## Protected Endpoints - FAQ Bantuan

- [ ] **GET /api/faq-bantuan**
  - Response 200
  - Data dengan relasi role

- [ ] **GET /api/faq-bantuan?role_id=1**
  - Response 200
  - Filter by role bekerja

- [ ] **POST /api/faq-bantuan**
  ```json
  {
    "judul": "Test FAQ",
    "jawaban": "Test jawaban FAQ",
    "role_id": 1
  }
  ```
  - Response 201

- [ ] **PUT /api/faq-bantuan/{id}**
  - Response 200

- [ ] **DELETE /api/faq-bantuan/{id}**
  - Response 200

---

## Protected Endpoints - Account Management

- [ ] **GET /api/account-management**
  - Response 200
  - List semua user dengan role

- [ ] **GET /api/account-management?role_id=2**
  - Response 200
  - Filter by role

- [ ] **POST /api/account-management**
  ```json
  {
    "name": "Test User",
    "username": "testuser",
    "email": "test@test.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role_id": 2,
    "dinas_id": 7,
    "status": "Active"
  }
  ```
  - Response 201

- [ ] **PUT /api/account-management/{id}**
  - Response 200

- [ ] **DELETE /api/account-management/{id}**
  - Response 200

---

## Error Handling

- [ ] Protected endpoint tanpa token → 401
- [ ] Invalid ID (999) → 404
- [ ] Missing required fields → 422
- [ ] Invalid enum value → 422
- [ ] Invalid email format → 422
- [ ] Expired token → 401

---

## Role-Based Access Testing

### Login sebagai berbagai role dan test access:

#### Diskominfo (Admin Kota)
- [ ] Login: diskominfo@example.com
- [ ] Akses semua dinas: ✓
- [ ] CRUD assets: ✓
- [ ] Approve/reject: ✓

#### OPD (User Dinas)
- [ ] Login: opd@dinkominfo.go.id
- [ ] Hanya lihat dinas sendiri (ID 7)
- [ ] CRUD assets untuk dinas sendiri: ✓
- [ ] Tidak bisa approve/reject

#### Verificator
- [ ] Login: verifikator@dinkominfo.go.id
- [ ] Bisa approve/reject asset: ✓
- [ ] Hanya untuk dinas sendiri

#### Auditor
- [ ] Login: auditor@example.com
- [ ] Read-only access: ✓
- [ ] Tidak bisa CRUD

---

## Performance & Data Integrity

- [ ] Pagination bekerja dengan baik
- [ ] Search/filter responsif
- [ ] Relasi data ter-load dengan benar
- [ ] Tidak ada N+1 query problem
- [ ] Validation messages jelas dan helpful
- [ ] Response time < 1 detik untuk simple queries

---

## Documentation Quality

- [ ] Swagger UI loading dengan baik
- [ ] All endpoints terdokumentasi
- [ ] Example values sesuai data seeder
- [ ] Response schemas lengkap
- [ ] Error responses terdokumentasi

---

## Summary

**Total Checklist Items:** ~100+

**Completed:** _____ / _____

**Issues Found:**
1. 
2. 
3. 

**Notes:**
- 
- 
- 

---

## Sign-off

**Tested by:** ___________________  
**Date:** ___________________  
**Status:** [ ] PASSED  [ ] FAILED  [ ] NEEDS REVIEW  

**Approved by:** ___________________  
**Date:** ___________________
