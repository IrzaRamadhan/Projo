# 🔐 Test User Credentials

## Quick Reference untuk Testing API

Semua user menggunakan password: **`password`**

---

## 1. Diskominfo (Admin Kota)

**Role:** Administrator Kota - Full Access  
**Email:** `diskominfo@example.com`  
**Password:** `password`  
**Dinas:** - (tidak terikat dinas tertentu)  
**Akses:**
- ✅ Lihat semua data dari semua dinas
- ✅ CRUD semua resource
- ✅ Approve/Reject asset
- ✅ Manage users

---

## 2. OPD - Dinas Kominfo

**Role:** OPD (Operator Dinas)  
**Email:** `opd@dinkominfo.go.id`  
**Password:** `password`  
**Dinas:** Dinas Komunikasi dan Informatika (ID: 7)  
**Akses:**
- ✅ Lihat data dinas sendiri
- ✅ CRUD asset untuk dinas sendiri
- ❌ Tidak bisa approve/reject
- ❌ Tidak bisa manage user

---

## 3. OPD - Dinas Kesehatan

**Role:** OPD (Operator Dinas)  
**Email:** `opd@dinkes.go.id`  
**Password:** `password`  
**Dinas:** Dinas Kesehatan (ID: 1)  
**Akses:**
- ✅ Lihat data dinas sendiri
- ✅ CRUD asset untuk dinas sendiri
- ❌ Tidak bisa approve/reject
- ❌ Tidak bisa manage user

---

## 4. Verifikator - Dinas Kominfo

**Role:** Verifikator  
**Email:** `verifikator@dinkominfo.go.id`  
**Password:** `password`  
**Dinas:** Dinas Komunikasi dan Informatika (ID: 7)  
**Akses:**
- ✅ Lihat data dinas sendiri
- ✅ Approve/Reject asset dari dinas sendiri
- ✅ Read-only untuk data lain
- ❌ Tidak bisa manage user

---

## 5. Verifikator - Dinas Kesehatan

**Role:** Verifikator  
**Email:** `verifikator@dinkes.go.id`  
**Password:** `password`  
**Dinas:** Dinas Kesehatan (ID: 1)  
**Akses:**
- ✅ Lihat data dinas sendiri
- ✅ Approve/Reject asset dari dinas sendiri
- ✅ Read-only untuk data lain
- ❌ Tidak bisa manage user

---

## 6. Auditor

**Role:** Auditor Kota  
**Email:** `auditor@example.com`  
**Password:** `password`  
**Dinas:** - (tidak terikat dinas tertentu)  
**Akses:**
- ✅ Read-only access untuk semua data
- ✅ Bisa audit semua dinas
- ❌ Tidak bisa CRUD
- ❌ Tidak bisa approve/reject

---

## 7. Admin Dinas - Kominfo

**Role:** Admin Dinas  
**Email:** `admin@dinkominfo.go.id`  
**Password:** `password`  
**Dinas:** Dinas Komunikasi dan Informatika (ID: 7)  
**Akses:**
- ✅ Full access untuk dinas sendiri
- ✅ CRUD asset dinas sendiri
- ✅ Manage user dinas sendiri
- ❌ Tidak bisa akses dinas lain

---

## 8. Admin Dinas - Kesehatan

**Role:** Admin Dinas  
**Email:** `admin@dinkes.go.id`  
**Password:** `password`  
**Dinas:** Dinas Kesehatan (ID: 1)  
**Akses:**
- ✅ Full access untuk dinas sendiri
- ✅ CRUD asset dinas sendiri
- ✅ Manage user dinas sendiri
- ❌ Tidak bisa akses dinas lain

---

## 9. Teknisi - Dinas Kominfo

**Role:** Teknisi  
**Email:** `teknisi@dinkominfo.go.id`  
**Password:** `password`  
**Dinas:** Dinas Komunikasi dan Informatika (ID: 7)  
**Akses:**
- ✅ Read-only Asset & Dashboard untuk dinas sendiri
- ❌ Tidak bisa CRUD
- ❌ Tidak bisa manage user

---

## 10. Bidang - Dinas Kesehatan

**Role:** Bidang  
**Email:** `bidang@dinkes.go.id`  
**Password:** `password`  
**Dinas:** Dinas Kesehatan (ID: 1)  
**Akses:**
- ✅ Read-only Asset & Dashboard untuk dinas sendiri
- ❌ Tidak bisa CRUD
- ❌ Tidak bisa manage user

---

## 11. Seksi - Dinas Kominfo

**Role:** Seksi  
**Email:** `seksi@dinkominfo.go.id`  
**Password:** `password`  
**Dinas:** Dinas Komunikasi dan Informatika (ID: 7)  
**Akses:**
- ✅ Read-only Asset & Dashboard untuk dinas sendiri
- ❌ Tidak bisa CRUD
- ❌ Tidak bisa manage user

---

## Login via API

### Request:
```bash
POST /api/login
Content-Type: application/json

{
  "email": "diskominfo@example.com",
  "password": "password"
}
```

### Response:
```json
{
  "status": "success",
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 604800,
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

## Authorization Header

Setelah login, gunakan token di header request:

```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

---

## Quick Test Commands (cURL)

### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"diskominfo@example.com","password":"password"}'
```

### Get Assets (dengan token)
```bash
curl -X GET http://localhost:8000/api/assets \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Get Vendors (public)
```bash
curl -X GET http://localhost:8000/api/vendors
```

---

## Testing Matrix

| User Role | Email | Can CRUD Assets | Can Approve | Can Manage Users | Scope |
|-----------|-------|-----------------|-------------|------------------|-------|
| Diskominfo | diskominfo@example.com | ✅ | ✅ | ✅ | All Dinas |
| OPD | opd@dinkominfo.go.id | ✅ | ❌ | ❌ | Own Dinas |
| Verificator | verifikator@dinkominfo.go.id | ❌ | ✅ | ❌ | Own Dinas |
| Auditor | auditor@example.com | ❌ | ❌ | ❌ | All Dinas (Read-only) |
| Admin Dinas | admin@dinkominfo.go.id | ✅ | ❌ | ✅ | Own Dinas |
| Teknisi | teknisi@dinkominfo.go.id | ❌ | ❌ | ❌ | Own Dinas (Read-only) |
| Bidang | bidang@dinkes.go.id | ❌ | ❌ | ❌ | Own Dinas (Read-only) |
| Seksi | seksi@dinkominfo.go.id | ❌ | ❌ | ❌ | Own Dinas (Read-only) |

---

## Notes

- Semua password: **`password`**
- Token expires dalam **7 hari** (604800 detik / 10080 menit)
- Refresh token berlaku sampai **30 hari** (43200 menit)
- Refresh token tersedia via `/api/refresh`
- Logout via `/api/logout`
- User info via `/api/me`

---

## Support

Jika ada masalah dengan credentials atau access:
1. Pastikan database sudah di-seed: `php artisan migrate:fresh --seed`
2. Check user di database: `SELECT * FROM users;`
3. Verify role assignments: `SELECT * FROM roles;`
