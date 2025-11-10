# Swagger API Testing Guide

## Quick Start

### 1. Generate Fresh Database dengan Seeder
```bash
php artisan migrate:fresh --seed
```

### 2. Akses Swagger UI
Buka browser dan akses:
```
http://localhost:8000/api/documentation
```

---

## Authentication

### Login untuk Mendapatkan Token

1. Cari endpoint **POST /api/login** di Swagger UI
2. Click "Try it out"
3. Gunakan salah satu credentials berikut:

#### Diskominfo User (Admin Kota)
```json
{
  "email": "diskominfo@example.com",
  "password": "password"
}
```

#### OPD User (Dinas Kominfo)
```json
{
  "email": "opd@dinkominfo.go.id",
  "password": "password"
}
```

#### Verifikator (Dinas Kominfo)
```json
{
  "email": "verifikator@dinkominfo.go.id",
  "password": "password"
}
```

#### Auditor
```json
{
  "email": "auditor@example.com",
  "password": "password"
}
```

4. Click "Execute"
5. Copy `access_token` dari response
6. Click tombol "Authorize" di atas (gembok hijau)
7. Paste token dengan format: `Bearer YOUR_TOKEN_HERE`
8. Click "Authorize"

---

## Testing Public Endpoints (Tanpa Auth)

### Vendors
- **GET /api/vendors** - List semua vendor (pagination)
  - Try: `per_page=10`, `search=PT Dell`
- **GET /api/vendors/{id}** - Detail vendor
  - Try: `id=1` (PT Dell Indonesia)

### Lokasi
- **GET /api/lokasi** - List semua lokasi (pagination)
  - Try: `per_page=10`, `search=Lantai 1`
- **GET /api/lokasi/{id}** - Detail lokasi
  - Try: `id=1` (Lantai 1 - Ruang Utama)

### Roles
- **GET /api/roles** - List semua role
- **GET /api/roles/{id}** - Detail role
  - Try: `id=1` (diskominfo)

### Dinas
- **GET /api/dinas** - List semua dinas
- **GET /api/dinas/{id}** - Detail dinas
  - Try: `id=7` (Dinas Komunikasi dan Informatika)

### Unit Kerja
- **GET /api/unit-kerja** - List semua unit kerja
- **GET /api/unit-kerja/{id}** - Detail unit kerja

### Sub Kategori
- **GET /api/sub-kategori** - List semua sub kategori
- **GET /api/sub-kategori/{id}** - Detail sub kategori
  - Try: `id=3` (Laptop)
- **GET /api/sub-kategori/by-kategori/{kategori}** - Filter by kategori
  - Try: `kategori=ti` atau `kategori=non-ti`

---

## Testing Protected Endpoints (Dengan Auth)

**PENTING:** Pastikan sudah login dan authorize dengan Bearer token!

### Assets
- **GET /api/assets** - List semua asset
  - Try dengan filter:
    - `kategori=ti`
    - `status=aktif`
    - `lokasi_id=1`

- **POST /api/assets** - Buat asset baru
  ```json
  {
    "nama_asset": "Laptop Test dari Swagger",
    "kategori": "ti",
    "jenis_asset": "barang",
    "lokasi_id": 1,
    "dinas_id": 7,
    "tanggal_pemeliharaan": "2025-11-10",
    "periode_pemeliharaan": "6",
    "status": "pending"
  }
  ```

- **GET /api/assets/{id}** - Detail asset
  - Try: `id=1`

- **PUT /api/assets/{id}** - Update asset
- **DELETE /api/assets/{id}** - Soft delete (ubah status jadi "dihapus")
- **POST /api/assets/{id}/approve** - Approve asset (untuk verificator)
- **POST /api/assets/{id}/reject** - Reject asset (untuk verificator)

### Vendors Admin (CRUD Protected)
- **POST /api/vendors-admin** - Buat vendor baru
  ```json
  {
    "nama": "PT Test Vendor dari Swagger"
  }
  ```

- **PUT /api/vendors-admin/{id}** - Update vendor
  - Try: `id=1`
  ```json
  {
    "nama": "PT Dell Indonesia - Updated"
  }
  ```

- **DELETE /api/vendors-admin/{id}** - Hapus vendor
  - Try: `id=20` (yang paling terakhir)

### Lokasi Admin (CRUD Protected)
- **POST /api/lokasi-admin** - Buat lokasi baru
  ```json
  {
    "nama": "Lantai 4 - Ruang Test",
    "alamat": "Gedung A, Lantai 4, Jl. Sudirman No. 123, Jakarta Pusat",
    "latitude": -6.202000,
    "longitude": 106.818400
  }
  ```

- **PUT /api/lokasi-admin/{id}** - Update lokasi
  - Try: `id=1`

- **DELETE /api/lokasi-admin/{id}** - Hapus lokasi
  - Try: `id=18` (yang paling terakhir)

### FAQ Bantuan
- **GET /api/faq-bantuan** - List semua FAQ
  - Try: `role_id=1`, `search=login`

- **POST /api/faq-bantuan** - Buat FAQ baru
  ```json
  {
    "judul": "Test FAQ dari Swagger",
    "jawaban": "Ini adalah jawaban test dari Swagger UI",
    "role_id": 1
  }
  ```

- **PUT /api/faq-bantuan/{id}** - Update FAQ
- **DELETE /api/faq-bantuan/{id}** - Hapus FAQ

### Account Management
- **GET /api/account-management** - List semua user
  - Try: `role_id=1`, `status=Active`

- **POST /api/account-management** - Buat user baru
  ```json
  {
    "name": "Test User dari Swagger",
    "username": "testuser",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role_id": 2,
    "dinas_id": 7,
    "status": "Active"
  }
  ```

- **PUT /api/account-management/{id}** - Update user
- **DELETE /api/account-management/{id}** - Hapus user

---

## Tips Testing

### 1. Menggunakan Filter dan Pagination
Hampir semua GET endpoints mendukung:
- `per_page` - Jumlah data per halaman (default: 10)
- `search` - Pencarian
- Filter spesifik (tergantung endpoint)

### 2. Testing CRUD Flow
Urutan yang disarankan:
1. **GET** - Lihat data yang ada
2. **POST** - Buat data baru
3. **GET** - Verifikasi data baru muncul
4. **PUT** - Update data
5. **GET** - Verifikasi perubahan
6. **DELETE** - Hapus data (jika perlu)

### 3. Error Handling
Coba test error cases:
- Login dengan password salah
- Buat data tanpa required fields
- Akses protected endpoint tanpa token
- Update/Delete dengan ID yang tidak ada

### 4. Role-Based Access
Test dengan user berbeda role:
- Diskominfo: Full access
- OPD: Terbatas pada dinas mereka
- Verificator: Bisa approve/reject
- Auditor: Read-only untuk semua data

---

## Expected Data dari Seeder

### Vendors (20 items)
- ID 1: PT Dell Indonesia
- ID 2: PT HP Indonesia
- ID 3: PT Lenovo Indonesia
- ...dst

### Lokasi (18 items)
- ID 1: Lantai 1 - Ruang Utama
- ID 2: Lantai 1 - Ruang Rapat
- ID 6: Lantai 2 - Ruang IT
- ...dst

### Dinas (20 items)
- ID 1: Dinas Kesehatan
- ID 7: Dinas Komunikasi dan Informatika
- ...dst

### Sub Kategori (20 items)
- ID 1: Server
- ID 2: Komputer Desktop
- ID 3: Laptop
- ID 4: Printer
- ...dst

### Users (10 items)
- Berbagai role: diskominfo, opd, verificator, auditor, dll

### Assets (11 items)
- 7 asset barang (ID 1-7)
- 4 asset SDM (ID 8-11)

---

## Troubleshooting

### Token Expired
Jika mendapat error "Token expired":
1. Login ulang via POST /api/login
2. Copy token baru
3. Re-authorize di Swagger

### Unauthorized
Jika mendapat "Unauthorized":
1. Pastikan sudah click tombol "Authorize"
2. Token diawali dengan "Bearer "
3. Token masih valid

### Validation Error
Jika mendapat "422 Validation Error":
1. Periksa required fields
2. Periksa format data (email, date, enum, dll)
3. Lihat error message untuk detail

### Not Found
Jika mendapat "404 Not Found":
1. Periksa ID yang digunakan
2. Pastikan data exists di database
3. Coba GET list dulu untuk lihat ID yang tersedia

---

## Regenerate Swagger Documentation

Jika melakukan perubahan pada controller:
```bash
php artisan l5-swagger:generate
```

Refresh browser untuk melihat perubahan.

---

## Support

Untuk issues atau pertanyaan, hubungi tim development.
