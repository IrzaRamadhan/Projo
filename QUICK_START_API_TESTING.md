# 🚀 Quick Start - API Testing Guide

## Langkah Cepat untuk Testing API

### 1️⃣ Akses Swagger UI
Buka browser dan akses:
```
http://localhost:8000/api/documentation
```

### 2️⃣ Login untuk Mendapatkan Token

**Langkah:**
1. Cari endpoint **POST /api/login**
2. Klik untuk expand
3. Klik tombol **"Try it out"**
4. Isi request body:
```json
{
  "email": "diskominfo@example.com",
  "password": "password"
}
```
5. Klik **"Execute"**
6. Copy **access_token** dari response

### 3️⃣ Authorize dengan Token

**Langkah:**
1. Klik tombol **"Authorize"** di pojok kanan atas Swagger UI
2. Paste token dengan format:
```
Bearer YOUR_TOKEN_HERE
```
Contoh:
```
Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```
3. Klik **"Authorize"**
4. Klik **"Close"**

### 4️⃣ Test Endpoint Protected

Sekarang Anda bisa test semua endpoint yang memerlukan authentication!

**Contoh test GET /api/dashboard:**
1. Cari endpoint **GET /api/dashboard**
2. Klik untuk expand
3. Klik **"Try it out"**
4. Klik **"Execute"**
5. Lihat response

**Contoh test GET /api/assets (dengan filter):**
1. Cari endpoint **GET /api/assets**
2. Klik untuk expand
3. Klik **"Try it out"**
4. Isi parameter filter (optional):
   - kategori: `ti`
   - status: `aktif`
5. Klik **"Execute"**
6. Lihat response

### 5️⃣ Test Create Asset

**Langkah:**
1. Cari endpoint **POST /api/assets**
2. Klik untuk expand
3. Klik **"Try it out"**
4. Isi request body (contoh):
```json
{
  "nama_aset": "Laptop Dell XPS 15",
  "kategori": "ti",
  "sub_kategori_id": 1,
  "lokasi_id": 1,
  "penanggungjawab": 2,
  "dinas_id": 1,
  "vendor_id": 1,
  "tanggal_perolehan": "2025-01-15",
  "tanggal_pemeliharaan": "2025-01-15",
  "periode_pemeliharaan": "6",
  "nilai_perolehan": 15000000,
  "kondisi": "baik",
  "keterangan": "Laptop untuk staff IT"
}
```
5. Klik **"Execute"**
6. Lihat response

**Catatan:** 
- Jika login sebagai **diskominfo**: asset langsung status `aktif` dan `disetujui`
- Jika login sebagai **opd**: asset status `pending` dan perlu verifikasi

---

## 📚 Testing Scenarios

### Scenario 1: User Management (Diskominfo)

**Login sebagai Diskominfo:**
```json
{
  "email": "diskominfo@example.com",
  "password": "password"
}
```

**Test endpoints:**
1. `GET /api/account-management` - Lihat semua user
2. `POST /api/account-management` - Buat user baru
3. `PUT /api/account-management/{id}` - Update user
4. `DELETE /api/account-management/{id}` - Hapus user

### Scenario 2: Asset Creation & Verification

**A. Login sebagai OPD:**
```json
{
  "email": "opd@example.com",
  "password": "password"
}
```

**B. Buat asset baru:**
- Gunakan `POST /api/assets`
- Asset akan status `pending`

**C. Logout dan login sebagai Verificator:**
```json
{
  "email": "verificator@example.com",
  "password": "password"
}
```

**D. Lihat asset pending:**
- `GET /api/assets?status=pending`

**E. Approve asset:**
- `POST /api/assets/{id}/approve`

### Scenario 3: FAQ Management

**Login sebagai Diskominfo:**

**Test endpoints:**
1. `GET /api/faq-bantuan` - Lihat semua FAQ
2. `GET /api/faq-bantuan/roles` - Lihat available roles
3. `POST /api/faq-bantuan` - Buat FAQ baru
```json
{
  "judul": "Bagaimana cara reset password?",
  "jawaban": "Silakan hubungi administrator untuk reset password",
  "role_id": 2
}
```
4. `PUT /api/faq-bantuan/{id}` - Update FAQ
5. `DELETE /api/faq-bantuan/{id}` - Hapus FAQ

### Scenario 4: Search & Filter

**A. Search Users:**
```
GET /api/account-management?search=diskominfo&per_page=10
```

**B. Filter Assets:**
```
GET /api/assets?kategori=ti&status=aktif&lokasi_id=1
```

**C. Search FAQs:**
```
GET /api/faq-bantuan?search=login&role_id=1
```

**D. Search Vendors:**
```
GET /api/vendors?search=PT&per_page=20
```

---

## 🔧 Troubleshooting

### Problem: "Unauthorized" Response
**Solution:**
1. Pastikan token sudah di-authorize
2. Pastikan format token: `Bearer YOUR_TOKEN`
3. Token mungkin expired, login ulang

### Problem: "Validation Error" 
**Solution:**
1. Periksa required fields
2. Periksa format data (email, date, number, dll)
3. Lihat error message di response

### Problem: "404 Not Found"
**Solution:**
1. Periksa URL endpoint
2. Pastikan ID yang digunakan exists
3. Periksa method HTTP (GET/POST/PUT/DELETE)

### Problem: "403 Forbidden"
**Solution:**
1. Periksa role user
2. Endpoint mungkin restricted untuk role tertentu
3. Login dengan user yang memiliki akses

---

## 📱 Test dengan Postman (Alternative)

### 1. Import Collection
Download dari Swagger UI:
- Klik link "Download OpenAPI specification"
- Import ke Postman

### 2. Setup Environment
Buat environment baru dengan variables:
- `base_url`: `http://localhost:8000/api`
- `token`: (kosongkan dulu)

### 3. Login
```
POST {{base_url}}/login
Body:
{
  "email": "diskominfo@example.com",
  "password": "password"
}
```

Copy token dari response, set ke environment variable `token`

### 4. Test Endpoints
Untuk protected endpoints, tambahkan header:
```
Authorization: Bearer {{token}}
```

---

## 🎯 Common Use Cases

### Use Case 1: Membuat dan Approve Asset
1. Login sebagai OPD → Buat asset → Status pending
2. Login sebagai Verificator → Approve asset → Status aktif

### Use Case 2: Manage Users
1. Login sebagai Diskominfo
2. GET users → Lihat semua user
3. POST user → Tambah user baru
4. PUT user → Update role/status
5. DELETE user → Hapus user (tidak bisa hapus diri sendiri)

### Use Case 3: Setup Master Data
1. Login sebagai Diskominfo
2. POST vendors → Tambah vendor
3. POST lokasi → Tambah lokasi dengan koordinat
4. GET sub-kategori → Lihat available categories

---

## 💡 Tips

1. **Testing Pagination:**
   - Gunakan parameter `per_page` untuk atur jumlah data per page
   - Default: 10 items per page

2. **Testing Search:**
   - Search di users: cari by name, email, username
   - Search di FAQ: cari by judul atau jawaban
   - Search di vendors/lokasi: cari by nama

3. **Testing File Upload:**
   - Di Swagger UI, gunakan file input untuk lampiran_file
   - Format supported: jpg, jpeg, png, pdf, doc, docx
   - Max size: 2MB

4. **Testing Filters:**
   - Combine multiple filters untuk hasil spesifik
   - Contoh: `?kategori=ti&status=aktif&lokasi_id=1`

---

## 📞 Need Help?

- Baca dokumentasi lengkap: `API_DOCUMENTATION.md`
- Lihat summary perbaikan: `RINGKASAN_PERBAIKAN_API.md`
- Check route list: `php artisan route:list --path=api`

---

**Happy Testing! 🎉**
