# 👥 User Seeder - Login Credentials

Semua user menggunakan **password yang sama**: `password`

## 📋 Daftar User dari Seeder

### 1️⃣ Admin Kota (Diskominfo)
```json
{
  "email": "diskominfo@example.com",
  "password": "password"
}
```
- **Role**: Diskominfo (Admin Kota)
- **Name**: Diskominfo User
- **Username**: diskominfo
- **Dinas**: Tidak terikat dinas (mengawasi semua)
- **Akses**: Full access ke seluruh sistem

---

### 2️⃣ OPD - Dinas Kominfo
```json
{
  "email": "opd@dinkominfo.go.id",
  "password": "password"
}
```
- **Role**: OPD (User Dinas)
- **Name**: OPD Dinas Kominfo
- **Username**: opd_kominfo
- **Dinas**: Dinas Komunikasi dan Informatika (ID: 7)
- **Akses**: Mengelola aset di dinas-nya

---

### 3️⃣ OPD - Dinas Kesehatan
```json
{
  "email": "opd@dinkes.go.id",
  "password": "password"
}
```
- **Role**: OPD (User Dinas)
- **Name**: OPD Dinas Kesehatan
- **Username**: opd_kesehatan
- **Dinas**: Dinas Kesehatan (ID: 1)
- **Akses**: Mengelola aset di dinas-nya

---

### 4️⃣ Verifikator - Dinas Kominfo
```json
{
  "email": "verifikator@dinkominfo.go.id",
  "password": "password"
}
```
- **Role**: Verifikator
- **Name**: Verifikator Dinas Kominfo
- **Username**: verif_kominfo
- **Dinas**: Dinas Komunikasi dan Informatika (ID: 7)
- **Akses**: Verifikasi aset di dinas-nya

---

### 5️⃣ Verifikator - Dinas Kesehatan
```json
{
  "email": "verifikator@dinkes.go.id",
  "password": "password"
}
```
- **Role**: Verifikator
- **Name**: Verifikator Dinas Kesehatan
- **Username**: verif_kesehatan
- **Dinas**: Dinas Kesehatan (ID: 1)
- **Akses**: Verifikasi aset di dinas-nya

---

### 6️⃣ Auditor
```json
{
  "email": "auditor@example.com",
  "password": "password"
}
```
- **Role**: Auditor
- **Name**: Auditor User
- **Username**: auditor
- **Dinas**: Tidak terikat (bisa audit semua dinas)
- **Akses**: Audit semua dinas

---

### 7️⃣ Admin Dinas - Kominfo
```json
{
  "email": "admin@dinkominfo.go.id",
  "password": "password"
}
```
- **Role**: Admin Dinas
- **Name**: Admin Dinas Kominfo
- **Username**: admin_kominfo
- **Dinas**: Dinas Komunikasi dan Informatika (ID: 7)
- **Akses**: Manage dinas-nya

---

### 8️⃣ Admin Dinas - Kesehatan
```json
{
  "email": "admin@dinkes.go.id",
  "password": "password"
}
```
- **Role**: Admin Dinas
- **Name**: Admin Dinas Kesehatan
- **Username**: admin_kesehatan
- **Dinas**: Dinas Kesehatan (ID: 1)
- **Akses**: Manage dinas-nya

---

### 9️⃣ Teknisi - Dinas Kominfo
```json
{
  "email": "teknisi@dinkominfo.go.id",
  "password": "password"
}
```
- **Role**: Teknisi
- **Name**: Teknisi Dinas Kominfo
- **Username**: teknisi_kominfo
- **Dinas**: Dinas Komunikasi dan Informatika (ID: 7)
- **Akses**: Read-only (Asset & Dashboard)

---

### 🔟 Bidang - Dinas Kesehatan
```json
{
  "email": "bidang@dinkes.go.id",
  "password": "password"
}
```
- **Role**: Bidang
- **Name**: Bidang Dinas Kesehatan
- **Username**: bidang_kesehatan
- **Dinas**: Dinas Kesehatan (ID: 1)
- **Akses**: Read-only (Asset & Dashboard)

---

### 1️⃣1️⃣ Seksi - Dinas Kominfo
```json
{
  "email": "seksi@dinkominfo.go.id",
  "password": "password"
}
```
- **Role**: Seksi
- **Name**: Seksi Dinas Kominfo
- **Username**: seksi_kominfo
- **Dinas**: Dinas Komunikasi dan Informatika (ID: 7)
- **Akses**: Read-only (Asset & Dashboard)

---

## 🚀 Cara Test di Swagger

1. Buka **Swagger UI**: http://127.0.0.1:8000/api/documentation
2. Cari endpoint **POST /api/login**
3. Click **"Try it out"**
4. Pilih salah satu email dari daftar di atas
5. Password selalu: `password`
6. Click **"Execute"**

### ✅ Response yang Benar:
```json
{
  "status": "success",
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 604800,  // 7 hari = 604800 detik
  "user": {
    "id": 1,
    "name": "Diskominfo User",
    "email": "diskominfo@example.com",
    "username": "diskominfo",
    "status": "Active",
    "role_id": 1
  }
}
```

---

## 🔐 Role ID Reference

| Role ID | Role Name    | Akses                          |
|---------|--------------|--------------------------------|
| 1       | Diskominfo   | Full access (Admin Kota)       |
| 2       | OPD          | CRUD aset di dinas-nya         |
| 3       | Verifikator  | Verifikasi aset di dinas-nya   |
| 4       | Auditor      | Audit semua dinas              |
| 5       | Admin Dinas  | Manage dinas-nya               |
| 6       | Teknisi      | Read-only                      |
| 7       | Bidang       | Read-only                      |
| 8       | Seksi        | Read-only                      |

---

## 📝 Notes

- Semua user sudah **verified** (`email_verified_at` sudah diisi)
- Semua user **status Active**
- Password di-hash menggunakan `Hash::make('password')`
- User pertama (Diskominfo) tidak punya `created_by` (NULL)
- User lainnya dibuat oleh Diskominfo User

---

## 🔄 Reset Seeder

Jika ingin reset database dan jalankan ulang seeder:

```bash
php artisan migrate:fresh --seed
```

⚠️ **Warning**: Command di atas akan **menghapus semua data** dan menjalankan ulang seeder!
