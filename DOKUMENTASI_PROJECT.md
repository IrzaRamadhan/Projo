# 📋 DOKUMENTASI LENGKAP PROJECT ARISE DIGITAL APP

## 🎯 OVERVIEW
**Arise Digital App** adalah sistem manajemen aset digital berbasis Laravel 12 untuk pemerintahan daerah yang mengelola aset TI dan Non-TI serta Sumber Daya Manusia (SDM) di berbagai dinas/instansi.

---

## 🏗️ STRUKTUR DATABASE

### **1. TABEL MASTER DATA**

#### **roles** - Role Pengguna
```
id          : Primary Key
name        : Nama role (unique)
            - diskominfo (Admin Kota)
            - admin dinas (Admin OPD)
            - opd (User Dinas)
            - verifikator (Verifikator Dinas)
            - auditor (Auditor)
timestamps
```

#### **dinas** - Dinas/Instansi
```
id          : Primary Key
nama        : Nama dinas/instansi
timestamps
```

#### **unit_kerja** - Unit Kerja dalam Dinas
```
id          : Primary Key
name        : Nama unit kerja
code        : Kode unit kerja (unique)
dinas_id    : FK → dinas (nullable)
description : Deskripsi unit kerja
timestamps
```

#### **sub_kategoris** - Sub Kategori Asset
```
id          : Primary Key
nama        : Nama sub kategori asset
timestamps
```

#### **lokasis** - Lokasi Asset
```
id          : Primary Key
nama        : Nama lokasi
alamat      : Alamat lengkap
latitude    : Koordinat latitude
longitude   : Koordinat longitude
timestamps
```

#### **vendors** - Vendor/Supplier
```
id          : Primary Key
nama        : Nama vendor
timestamps
```

#### **kompetensis** - Master Kompetensi SDM (28 jenis)
```
id          : Primary Key
nama        : Nama kompetensi (unique)
deskripsi   : Deskripsi kompetensi
timestamps
```

---

### **2. TABEL MANAJEMEN PENGGUNA**

#### **users** - Data Pengguna
```
id                  : Primary Key
name                : Nama lengkap
username            : Username (unique)
email               : Email (unique)
email_verified_at   : Waktu verifikasi email
password            : Password (hashed)
dinas_id            : FK → dinas (nullable)
role_id             : FK → roles
status              : Enum(Active, Inactive, Suspended)
otp_code            : Kode OTP 6 digit
otp_expires_at      : Waktu kadaluarsa OTP
otp_last_sent_at    : Waktu pengiriman OTP terakhir
otp_attempts        : Jumlah percobaan OTP
google_id           : ID Google OAuth
profile_picture     : Path foto profil
alamat              : Alamat pengguna
created_by          : FK → users (nullable)
updated_by          : FK → users (nullable)
remember_token
timestamps
```

#### **password_reset_tokens**
```
email       : Primary Key
token       : Token reset password
created_at  : Waktu pembuatan
```

#### **sessions** - Session Management
```
id              : Primary Key
user_id         : FK → users (nullable)
ip_address      : IP address user
user_agent      : Browser/device info
payload         : Session data
last_activity   : Unix timestamp
```

---

### **3. TABEL MANAJEMEN ASSET**

#### **assets** - Asset Utama (Parent)
```
id                      : Primary Key
kode_bmd                : Kode Barang Milik Daerah
nomor_seri              : Nomor seri perangkat
nama_asset              : Nama aset
dinas_id                : FK → dinas
kategori                : Enum(ti, non-ti)
lokasi_id               : FK → lokasis
tanggal_pemeliharaan    : Tanggal maintenance
periode_pemeliharaan    : Enum(3, 6, 12) bulan
jenis_asset             : Enum(barang, sdm)
status                  : Enum(pending, ditolak, aktif, pemeliharaan, non_aktif, dihapus)
penanggung_jawab_id     : FK → users (nullable)
lifecycle_phase         : Fase lifecycle asset
decommission_status     : Status decommission
disposal_status         : Status disposal
created_by              : FK → users (nullable)
updated_by              : FK → users (nullable)
timestamps
indexes: kode_bmd, nomor_seri, nama_asset, status
```

#### **asset_barangs** - Detail Asset Barang
```
id                  : Primary Key
asset_id            : FK → assets (cascade)
sub_kategori_id     : FK → sub_kategoris (nullable)
penanggung_jawab    : FK → users (nullable)
vendor_id           : FK → vendors (nullable)
nilai_perolehan     : Nilai perolehan (Rupiah)
tanggal_perolehan   : Tanggal perolehan
kondisi             : Enum(baik, rusak-ringan, rusak-berat)
lampiran_file       : Path file lampiran
lampiran_link       : Link eksternal
keterangan          : Keterangan tambahan
asset_parent_id     : FK → assets (parent-child relation)
is_parent           : Boolean (apakah parent)
is_child            : Boolean (apakah child)
children_count      : Jumlah child asset
last_maintenance_date   : Tanggal maintenance terakhir
next_maintenance_date   : Tanggal maintenance berikutnya
timestamps
```

#### **asset_sdms** - Detail Asset SDM
```
id                      : Primary Key
asset_id                : FK → assets (cascade)
unit_kerja_id           : FK → unit_kerja (nullable)
nip                     : NIP pegawai
jabatan                 : Jabatan
catatan                 : Catatan tambahan
last_maintenance_date   : Tanggal maintenance terakhir (1 tahun)
next_maintenance_date   : Tanggal maintenance berikutnya
timestamps
```

#### **asset_sdm_sertifikats** - Sertifikat Kompetensi SDM
```
id              : Primary Key
asset_sdm_id    : FK → asset_sdms (cascade)
kompetensi_id   : FK → kompetensis (cascade)
nama            : Nama sertifikat
lampiran        : Path file sertifikat (max 2MB)
timestamps
```

---

### **4. TABEL LOGGING & TRACKING**

#### **asset_lifecycle_logs** - Log Lifecycle Asset
```
id          : Primary Key
asset_id    : FK → assets (cascade)
user_id     : FK → users
action      : Enum(operation_start, maintenance_start, maintenance_complete,
              decommission_proposed, decommission_verified, decommission_rejected,
              disposal_proposed, disposal_verified, disposal_rejected,
              disposal_completed, reactivated, data_updated)
from_phase  : Fase asal
to_phase    : Fase tujuan
notes       : Catatan
metadata    : Data tambahan (JSON)
timestamps
indexes: asset_id, action, created_at
```

#### **asset_maintenance_logs** - Log Pemeliharaan Asset
```
id                  : Primary Key
asset_id            : FK → assets (cascade)
tanggal_jadwal      : Tanggal dijadwalkan
tanggal_realisasi   : Tanggal selesai
vendor_id           : FK → vendors (nullable)
biaya               : Biaya pemeliharaan (Rupiah)
catatan_teknis      : Detail pemeliharaan
jenis_pemeliharaan  : Enum(terjadwal, insidental)
bukti               : Path file bukti
teknisi             : Nama teknisi
status              : Enum(dijadwalkan, selesai, dibatalkan)
created_by          : FK → users
updated_by          : FK → users (nullable)
timestamps
soft_deletes
```

#### **user_logs** - Log Aktivitas User
```
id                      : Primary Key
user_id                 : FK → users (nullable)
action_type             : Tipe aksi (create, update, delete, transfer)
target_type             : Model target (polymorphic)
target_id               : ID target
description             : Deskripsi aktivitas
meta                    : Detail payload (JSON)
ip_address              : IP address
user_agent              : Browser/device info
method                  : HTTP method (GET, POST, PUT, DELETE)
url                     : URL request
requires_verification   : Boolean (butuh verifikasi)
status                  : Enum(pending, approved, rejected)
verified_at             : Waktu verifikasi
verified_by             : FK → users (nullable)
verification_note       : Catatan verifikasi
timestamps
indexes: user_id+created_at, action_type, target_type+target_id, status
```

#### **notifications** - Notifikasi
```
id              : UUID Primary Key
type            : Tipe notifikasi
notifiable_type : Model penerima (polymorphic)
notifiable_id   : ID penerima
data            : Data notifikasi (text)
read_at         : Waktu dibaca
timestamps
```

---

### **5. TABEL SDM (Legacy)**

#### **sdm** - Data SDM (Tabel Lama)
```
sdm_id              : UUID Primary Key
nama_sdm            : Nama lengkap
nip                 : NIP (nullable)
jabatan             : Jabatan
unit_kerja          : Unit kerja
dinas_id            : FK → dinas
status_kepegawaian  : Enum(ASN, Non-ASN, Kontrak, Magang)
tingkat_pendidikan  : Pendidikan terakhir
kompetensi          : Kompetensi utama
sertifikasi         : Sertifikasi profesional
pengalaman_kerja    : Pengalaman (tahun)
peran_sistem        : Peran di sistem
tingkat_risiko_sdm  : Enum(Low, Medium, High)
status_sdm          : Enum(Aktif, Tidak Aktif, Mutasi, Pensiun)
tanggal_bergabung   : Tanggal bergabung
asset_parent_id     : Relasi ke asset (nullable)
created_by          : FK → users (nullable)
updated_by          : FK → users (nullable)
timestamps
indexes: nip, nama_sdm, dinas_id, status_sdm
```

---

### **6. TABEL FAQ & BANTUAN**

#### **faq_bantuans** - FAQ & Bantuan
```
id          : Primary Key
judul       : Judul pertanyaan
jawaban     : Jawaban (text)
role_id     : FK → roles (cascade)
timestamps
```

---

### **7. TABEL RELASI TAMBAHAN**

#### **asset_closure** - Closure Table untuk Hierarki Asset
```
(Struktur untuk mengelola parent-child relationship asset)
```

#### **ci_relation** - Relasi Configuration Item
```
(Untuk CMDB - Configuration Management Database)
```

#### **asset_parent_audit** - Audit Parent-Child Relationship
```
(Log perubahan relasi parent-child asset)
```

---

## 📱 MENU & FITUR LENGKAP

### **🔐 MENU AUTENTIKASI**
1. **Login**
   - Login dengan username/email & password
   - Login dengan Google OAuth
   - Remember me functionality
   - JWT Token authentication untuk API

2. **Register** (Jika diaktifkan)
   - Registrasi user baru
   - Validasi email unique & username unique

3. **Forgot Password**
   - Request OTP via email
   - Verifikasi OTP (6 digit)
   - Resend OTP (max attempts)
   - Reset password dengan OTP valid
   - OTP expires dalam waktu tertentu

---

### **📊 DASHBOARD**
**Route:** `/dashboard`
**Access:** Semua role yang login

**Fitur:**
- Statistik ringkasan (jumlah asset, user, dinas, dll)
- Chart & visualisasi data
- Quick access ke menu utama
- Notifikasi terbaru
- Role-specific dashboard view

---

### **👥 ACCOUNT MANAGEMENT (Manajemen Pengguna)**
**Route:** `/account-management`
**Access:** Diskominfo, Admin Dinas, Auditor

**Role-Based Access:**
- **Diskominfo:** Full CRUD semua dinas
- **Admin Dinas:** CRUD hanya dinas sendiri
- **Auditor:** View-only semua dinas

**Fitur:**
1. **List Users**
   - Filter berdasarkan role, dinas, status
   - Pagination & search
   - Bulk actions (bulk delete)
   - Export to Excel

2. **Create User**
   - Input: name, username, email, password, dinas, role, status
   - Validasi: email & username unique
   - Auto-generate password option
   - Status: pending (perlu approval Diskominfo)

3. **Edit User**
   - Update data user
   - Change password
   - Update profile picture
   - Update alamat

4. **Delete User**
   - Soft delete atau hard delete
   - Bulk delete multiple users
   - Confirmation modal

5. **Approval/Rejection** (Diskominfo only)
   - Approve user baru
   - Reject dengan alasan
   - Notifikasi ke user terkait

6. **Request Reset Akses** (OPD)
   - OPD request reset password/akses
   - Admin Dinas approve/reject

7. **Export**
   - Export semua data ke Excel
   - Filter sebelum export

---

### **📦 ASSET BARANG**
**Route:** `/asset-barang`
**Access:** Diskominfo, Admin Dinas, OPD, Verifikator, Auditor

**Business Flow:**
```
Pengajuan (pending) → Approval/Reject (Verifikator) → Aktif → 
Pemeliharaan → Decommission → Disposal → Dihapus
```

**Status Asset:**
- `pending` - Menunggu approval
- `ditolak` - Ditolak oleh verifikator
- `aktif` - Asset aktif/operasional
- `pemeliharaan` - Dalam maintenance
- `non_aktif` - Sudah decommission
- `dihapus` - Sudah disposal

**Role-Based Access:**

1. **CREATE (Pengajuan)**
   - **Role:** Diskominfo, Admin Dinas, OPD
   - **Fitur:**
     - Input data asset lengkap
     - Upload lampiran file/link
     - Pilih parent asset (jika child)
     - Auto status: `pending`
     - Notifikasi ke verifikator

2. **APPROVAL/REJECTION**
   - **Role:** Verifikator Dinas
   - **Fitur:**
     - Approve: `pending` → `aktif`
     - Reject: `pending` → `ditolak`
     - Input alasan reject
     - Notifikasi ke pengaju

3. **PEMELIHARAAN (UPDATE/MAINTENANCE)**
   - **Role:** Diskominfo, Admin Dinas, OPD
   - **Fitur:**
     - Update data asset
     - Start maintenance: `aktif` → `pemeliharaan`
     - Complete maintenance: `pemeliharaan` → `aktif`
     - Log maintenance ke `asset_maintenance_logs`
     - Upload bukti maintenance
     - Input biaya & teknisi

4. **DECOMMISSION**
   - **Pengajuan:** Diskominfo, Admin Dinas, OPD
   - **Approval:** Diskominfo, Verifikator
   - **Flow:**
     - Propose: `aktif` → `pending_decommission`
     - Approve: → `non_aktif`
     - Reject: → `aktif`
   - **Fitur:**
     - Input alasan decommission
     - Verifikasi oleh pejabat berwenang
     - Log lifecycle

5. **DISPOSAL**
   - **Pengajuan:** Diskominfo, Admin Dinas, OPD
   - **Approval:** Diskominfo, Verifikator
   - **Flow:**
     - Propose: `non_aktif` → `pending_disposal`
     - Approve: → `dihapus`
     - Reject: → `non_aktif`
   - **Fitur:**
     - Input metode disposal
     - Verifikasi disposal
     - Final deletion log

6. **READ ACCESS**
   - **Role:** Semua role
   - **Fitur:**
     - List asset dengan filter
     - Detail asset
     - Lifecycle history
     - Maintenance history
     - Export to Excel
     - Search & filter advanced
     - Grafik barcode asset

7. **DELETE (Hard Delete)**
   - **Role:** Diskominfo only
   - **Fitur:** Hapus permanen dari database

**Fitur Tambahan:**
- **Parent-Child Relationship**
  - Asset bisa punya parent (misal: Server → Virtual Machine)
  - Tracking children count
  - Closure table untuk hierarki
  
- **Maintenance Scheduling**
  - Periode: 3, 6, atau 12 bulan
  - Auto reminder maintenance
  - Track tanggal terakhir & berikutnya

- **Barcode Generation**
  - Generate barcode untuk setiap asset
  - Print barcode label

---

### **👤 ASSET SDM (Sumber Daya Manusia)**
**Route:** `/asset-sdm`
**Access:** Diskominfo, Admin Dinas, OPD, Verifikator, Auditor

**Business Flow:** Sama dengan Asset Barang
```
Pengajuan → Approval → Aktif → Pemeliharaan → Decommission → Disposal
```

**Data Asset SDM:**
- NIP pegawai
- Jabatan
- Unit Kerja
- Catatan
- Sertifikat kompetensi (multiple)

**Fitur Khusus:**

1. **Manajemen Sertifikat Kompetensi**
   - Upload sertifikat (max 2MB)
   - Pilih jenis kompetensi (28 jenis)
   - Multiple sertifikat per SDM
   - Download sertifikat
   - Delete sertifikat
   - Format: PDF, DOC, DOCX, JPG, JPEG, PNG

2. **Master Kompetensi (28 jenis):**
   - **Teknis IT (10):** Programming, Database, Networking, Cybersecurity, dll
   - **Manajerial (4):** Leadership, Project Management, dll
   - **Administrasi (3):** Office Administration, dll
   - **Soft Skills (3):** Communication, Problem Solving, dll
   - **Khusus Pemerintahan (4):** e-Government, dll
   - **Lainnya (4):** Training, dll

3. **Pemeliharaan Tahunan**
   - Periode: 1 tahun sekali
   - Auto tracking last & next maintenance date
   - Filter SDM yang perlu maintenance
   - Update data saat maintenance
   - Upload sertifikat baru

**Access Control sama dengan Asset Barang**

---

### **📍 LOKASI**
**Route:** `/lokasi`
**Access:** Semua role (login)

**Fitur:**
1. List lokasi dengan map view
2. Create lokasi baru
   - Input: nama, alamat, latitude, longitude
   - Map picker untuk koordinat
3. Edit lokasi
4. Delete lokasi (soft/hard delete)
5. Bulk delete
6. Export to Excel
7. View lokasi di map (Google Maps/Leaflet)

---

### **🏢 VENDOR**
**Route:** `/vendor`
**Access:** Semua role (login)

**Fitur:**
1. List vendor
2. Create vendor
3. Edit vendor
4. Delete vendor
5. Bulk delete
6. Export to Excel
7. View vendor detail & asset terkait

---

### **❓ FAQ & BANTUAN**
**Route:** `/faq-bantuan`
**Access:** Semua role (login)

**Fitur:**
1. **List FAQ**
   - Filter by role
   - Search judul/jawaban
   - Pagination

2. **Create FAQ**
   - Input: judul, jawaban, role target
   - Rich text editor untuk jawaban

3. **Edit FAQ**
4. **Delete FAQ**
5. **Bulk Delete**
6. **Export to Excel**

**Role-Specific FAQ:**
- Setiap FAQ ditargetkan untuk role tertentu
- User hanya melihat FAQ sesuai role-nya

---

### **📋 SDM (Data SDM - Legacy)**
**Route:** `/sdm`
**Access:** OPD, Verifikator, Auditor, Diskominfo

**Fitur:**
1. List SDM dengan filter
2. Create SDM baru
   - Data lengkap: NIP, jabatan, unit kerja, kompetensi, sertifikasi, dll
   - Status kepegawaian
   - Tingkat risiko
3. Edit SDM
4. Delete SDM
5. Export to Excel
6. View detail SDM

**Note:** Tabel ini berbeda dengan Asset SDM (tabel lama untuk data SDM umum)

---

### **📝 USER LOGS (Log Aktivitas)**
**Route:** `/user-logs`
**Access:** Semua role (login)

**Fitur:**
1. **List Logs**
   - Filter by user, action, target, date range
   - Pagination
   - Search

2. **Pending Logs**
   - Logs yang perlu verifikasi
   - Approval workflow

3. **Approve/Reject Logs**
   - Verifikator approve/reject aktivitas tertentu
   - Input verification note

4. **Export Logs**
   - Export to Excel
   - Filter sebelum export

**Logged Actions:**
- Create, Update, Delete asset/user/data
- Transfer asset
- Approval/rejection
- Login/logout
- Password change
- dll

---

### **🔔 NOTIFICATIONS**
**Fitur:**
1. Real-time notifications
2. Mark as read/unread
3. Mark all as read
4. Notification bell icon dengan counter
5. Dropdown notification list

**Jenis Notifikasi:**
- Asset approval/rejection
- User approval/rejection
- Maintenance reminder
- Decommission/disposal request
- dll

---

### **🔍 GLOBAL SEARCH**
**Route:** `/search`
**Access:** Semua role (login)

**Fitur:**
- Search across all modules (asset, user, lokasi, vendor, dll)
- Autocomplete
- Filter by module
- Quick access ke hasil

---

### **👤 PROFILE USER**
**Route:** `/profile-user`
**Access:** Semua role (login)

**Fitur:**
1. View profile
2. Edit profile
   - Update: name, email, username, alamat
   - Upload profile picture
3. Change password
4. View activity history

---

### **📊 CHANGELOG**
**Route:** `/changelog`
**Access:** Semua role (login)

**Fitur:**
1. List perubahan sistem
2. View detail changelog
3. Filter by date/version

---

### **📄 API DOCUMENTATION**
**Route:** `/api-docs`, `/swagger`
**Access:** Public/Login

**Fitur:**
- Swagger UI untuk API documentation
- L5-Swagger integration
- Test API endpoints
- View request/response examples

---

## 🔐 ROLE-BASED ACCESS CONTROL (RBAC)

### **1. Diskominfo (Admin Kota)**
**Hak Akses Tertinggi:**
- ✅ Full CRUD semua data (asset, user, dll) di semua dinas
- ✅ Approval/rejection tanpa verifikator
- ✅ Hard delete data
- ✅ View all reports & analytics
- ✅ Manage master data (lokasi, vendor, sub kategori)
- ✅ Manage FAQ untuk semua role
- ✅ View & approve user logs

### **2. Admin Dinas (Admin OPD)**
**Admin Tingkat Dinas:**
- ✅ CRUD user dalam dinas sendiri
- ✅ CRUD asset (barang & SDM) dinas sendiri
- ✅ Propose decommission/disposal
- ✅ Start/complete maintenance
- ❌ Tidak bisa approve asset (butuh verifikator)
- ✅ View reports dinas sendiri
- ✅ Manage lokasi & vendor

### **3. OPD (User Dinas)**
**User Operasional:**
- ✅ Create asset (pending approval)
- ✅ Edit asset yang diajukan sendiri (sebelum approve)
- ✅ Start/complete maintenance
- ✅ Propose decommission/disposal
- ✅ View asset dinas sendiri
- ✅ Request reset akses
- ❌ Tidak bisa CRUD user
- ❌ Tidak bisa approve

### **4. Verifikator (Verifikator Dinas)**
**Approval Officer:**
- ✅ Approve/reject pengajuan asset
- ✅ Approve/reject decommission
- ✅ Approve/reject disposal
- ✅ Approve/reject user logs (jika require verification)
- ✅ View asset dinas terkait
- ❌ Tidak bisa create/edit asset
- ❌ Tidak bisa CRUD user

### **5. Auditor**
**View-Only Access:**
- ✅ View all data (asset, user, logs) semua dinas
- ✅ View reports & analytics
- ✅ Export data
- ❌ Tidak bisa CRUD apapun
- ❌ Tidak bisa approve/reject
- ❌ Read-only access

---

## 🛠️ TEKNOLOGI & DEPENDENCIES

### **Backend:**
- **Framework:** Laravel 12 (PHP 8.2+)
- **Database:** MySQL/PostgreSQL
- **Authentication:** 
  - JWT (tymon/jwt-auth)
  - Laravel Sanctum
  - Laravel Socialite (Google OAuth)
- **API Documentation:** L5-Swagger
- **Excel Export:** Maatwebsite Excel
- **Barcode:** Milon Barcode

### **Frontend:**
- **UI Framework:** Bootstrap 5.3
- **Icons:** 
  - Bootstrap Icons
  - Remixicon
- **Build Tool:** Laravel Mix (Webpack)
- **CSS:** SASS/SCSS
- **JavaScript:** Vanilla JS + Alpine.js (optional)

### **Development Tools:**
- **Testing:** PHPUnit
- **Code Quality:** Laravel Pint
- **Development:** Laravel Sail (Docker)
- **Logging:** Laravel Pail
- **Queue:** Laravel Queue

---

## 📂 FITUR TAMBAHAN

### **1. Export to Excel**
- Export semua data (asset, user, vendor, lokasi, FAQ, SDM, logs)
- Custom format dengan header
- Filter sebelum export
- Export class untuk setiap module

### **2. Bulk Actions**
- Bulk delete untuk semua module
- Select all/deselect all
- Confirmation modal sebelum delete

### **3. Logging System**
- Middleware `log.action` untuk tracking semua aktivitas
- Log ke `user_logs` table
- Capture: user, action, target, IP, user agent, dll
- Verification workflow untuk action tertentu

### **4. Email Notifications**
- OTP untuk forgot password
- Approval/rejection notification
- Maintenance reminder
- System notifications
- Mail configuration (SMTP)

### **5. File Upload**
- Upload lampiran asset (file/link)
- Upload sertifikat SDM (max 2MB)
- Upload profile picture
- Upload bukti maintenance
- Storage: `storage/app/public/`
- Symlink: `php artisan storage:link`

### **6. Advanced Search & Filter**
- Global search across modules
- Filter by multiple criteria
- Date range filter
- Status filter
- Role filter
- Dinas filter

### **7. Lifecycle Management**
- Complete asset lifecycle tracking
- Lifecycle logs untuk audit trail
- Status transition validation
- Workflow approval untuk critical actions

### **8. Parent-Child Asset Management**
- Hierarki asset (server → VM → container)
- Closure table untuk efficient queries
- Children count tracking
- Audit trail parent-child changes

---

## 🗂️ FILE STRUCTURE PENTING

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── AccountManagementController.php
│   │   │   ├── AssetBarangController.php
│   │   │   ├── AssetSdmController.php
│   │   │   ├── FaqBantuanController.php
│   │   │   ├── LokasiController.php
│   │   │   ├── VendorController.php
│   │   │   ├── SdmController.php
│   │   │   └── ...
│   │   ├── Api/
│   │   │   └── Admin/ (API Controllers)
│   │   ├── Auth/
│   │   │   └── GoogleController.php
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── NotificationController.php
│   │   └── UserLogController.php
│   ├── Middleware/
│   │   ├── CheckRole.php
│   │   └── LogAction.php
│   └── Requests/ (Form Validation)
├── Models/
│   ├── Asset.php
│   ├── AssetBarang.php
│   ├── AssetSdm.php
│   ├── User.php
│   ├── Role.php
│   ├── Dinas.php
│   └── ...
├── Exports/ (Excel Export Classes)
├── Notifications/ (Email Notifications)
└── Services/ (Business Logic)

routes/
├── web.php (Main routes)
├── api.php (API routes)
├── account-management/web.php
├── asset/web.php
├── sdm/web.php
├── lokasi/web.php
├── vendor/web.php
└── faq-bantuan/web.php

database/
├── migrations/ (38 migration files)
└── seeders/
    └── KompetensiSeeder.php

resources/
├── views/
│   ├── auth/ (Login, Register, Forgot Password)
│   ├── admin/ (Admin views)
│   ├── asset-barang/
│   ├── asset-sdm/
│   └── ...
└── assets/ (JS, CSS, Images)
```

---

## 🚀 WORKFLOW UTAMA

### **1. Workflow Asset Barang/SDM:**
```
1. OPD/Admin Dinas → Create Asset (status: pending)
2. System → Notifikasi ke Verifikator Dinas
3. Verifikator → Approve/Reject
   - Approve → status: aktif
   - Reject → status: ditolak, notifikasi ke pengaju
4. OPD/Admin Dinas → Start Maintenance (aktif → pemeliharaan)
5. OPD/Admin Dinas → Complete Maintenance (pemeliharaan → aktif)
6. OPD/Admin Dinas → Propose Decommission (aktif → pending_decommission)
7. Verifikator/Diskominfo → Approve/Reject Decommission
   - Approve → status: non_aktif
   - Reject → status: aktif
8. OPD/Admin Dinas → Propose Disposal (non_aktif → pending_disposal)
9. Verifikator/Diskominfo → Approve/Reject Disposal
   - Approve → status: dihapus
   - Reject → status: non_aktif
```

### **2. Workflow User Management:**
```
1. Admin Dinas → Create User (status: pending)
2. System → Notifikasi ke Diskominfo
3. Diskominfo → Approve/Reject
   - Approve → status: Active
   - Reject → status: Inactive, notifikasi alasan
4. User → Login → Dashboard sesuai role
```

### **3. Workflow Forgot Password:**
```
1. User → Request OTP via email
2. System → Send OTP (6 digit, expires 15 menit)
3. User → Input OTP
4. System → Verify OTP
5. User → Reset Password
6. System → Update password, clear OTP
```

---

## 📊 DIAGRAM ENTITY RELATIONSHIP (ERD)

### **Relasi Utama:**

```
users ──────┬─── dinas
            │
            ├─── roles
            │
            └─── created/updated assets

assets ─────┬─── asset_barangs (1:1)
            │
            ├─── asset_sdms (1:1)
            │
            ├─── dinas
            │
            ├─── lokasis
            │
            ├─── asset_lifecycle_logs (1:N)
            │
            └─── asset_maintenance_logs (1:N)

asset_barangs ──┬─── sub_kategoris
                │
                ├─── vendors
                │
                ├─── users (penanggung_jawab)
                │
                └─── assets (parent)

asset_sdms ─────┬─── unit_kerja
                │
                └─── asset_sdm_sertifikats (1:N)

asset_sdm_sertifikats ─── kompetensis

user_logs ──────┬─── users
                │
                └─── polymorphic target

notifications ─── polymorphic notifiable (users)

risk_assessments ──┬─── dinas
                   │
                   ├─── users (creator, PIC)
                   │
                   ├─── assets (nullable)
                   │
                   └─── risk_settings (multiple FK untuk area, level, kategori)

risk_matrix_configs ─── risk_settings (untuk level)
```

---

## 🛡️ MANAJEMEN RISIKO SPBE

### **Route:** `/risk-assessments`, `/risk-settings`
### **Access:** Diskominfo, Admin Dinas, OPD, Verifikator, Auditor

**Implementasi sesuai PermenPANRB No. 5/2020 Bab III & ISO 31000:2018**

---

### **TABEL DATABASE RISK MANAGEMENT**

#### **risk_settings** - Master Konfigurasi Risiko
```
id                  : Primary Key
name                : Nama konfigurasi
type                : Enum(kategori_risiko, area_dampak, level_possibility, level_impact)
value               : Integer (1-5) untuk level_possibility/level_impact
description         : Text - Deskripsi lengkap
order_index         : Integer - Urutan tampilan
selera_risiko_min   : Integer - Minimum selera risiko (khusus kategori_risiko)
is_active           : Boolean - Status aktif
timestamps
```

#### **risk_matrix_configs** - Matriks Analisis Risiko 5×5
```
id                  : Primary Key
level_possibility   : Integer (1-5) - Level kemungkinan
level_impact        : Integer (1-5) - Level dampak
besaran_risiko      : Integer (1-25) - Nilai dari matriks standar ISO 31000
risk_category       : String - Sangat Rendah, Rendah, Sedang, Tinggi, Sangat Tinggi
color_code          : String - Kode warna (#hex)
timestamps
```

**Matriks 5×5 Standar ISO 31000:**
```
Kemungkinan | Dampak 1 | Dampak 2 | Dampak 3 | Dampak 4 | Dampak 5
------------|----------|----------|----------|----------|----------
     5      |    9     |    15    |    18    |    23    |    25
     4      |    6     |    12    |    16    |    19    |    24
     3      |    4     |    10    |    14    |    17    |    22
     2      |    2     |     7    |    11    |    13    |    21
     1      |    1     |     3    |     5    |     8    |    20
```

**Kategori Risiko:**
- **1-5:** Sangat Rendah (🔵 #93c5fd)
- **6-10:** Rendah (🟢 #86efac)
- **11-15:** Sedang (🟡 #fde047)
- **16-20:** Tinggi (🟠 #fdba74)
- **21-25:** Sangat Tinggi (🔴 #f87171)

#### **risk_assessments** - Penilaian Risiko SPBE
```
id                      : Primary Key
judul_risiko            : String
deskripsi_risiko        : Text
dinas_id                : FK → dinas
user_id                 : FK → users (pembuat)
asset_id                : FK → assets (nullable)
area_dampak_id          : FK → risk_settings
level_kemungkinan_id    : FK → risk_settings
level_dampak_id         : FK → risk_settings
besaran_risiko          : Integer (1-25)
kategori_risiko_id      : FK → risk_settings (nullable)
penyebab_risiko         : Text (nullable)
dampak_risiko           : Text (nullable)
mitigasi_risiko         : Text (nullable)
rencana_tindak_lanjut   : Text (nullable)
pic_id                  : FK → users (nullable)
target_date             : Date (nullable)
status                  : Enum(draft, active, mitigated, closed)
timestamps
soft_deletes
```

---

### **FITUR MANAJEMEN RISIKO**

**1. KONFIGURASI RISIKO (Diskominfo Only)**
- CRUD Master Kategori Risiko
- CRUD Area Dampak
- CRUD Level Kemungkinan & Dampak
- Edit Matriks Risiko 5×5
- Inisialisasi Data Default
- Set Selera Risiko Minimum

**2. PENILAIAN RISIKO**
- Create/Edit Assessment (Diskominfo, Admin Dinas, OPD)
- Auto-calculate besaran dari matriks ISO 31000
- Real-time calculation via API
- View all assessments (role-based filtering)
- Export to Excel

**3. MATRIKS RISIKO VIEW**
- `/risk-settings/matrix` - Read-only untuk semua role
- `/diskominfo/risk-settings/matrix` - Editable untuk Diskominfo
- Visualisasi interaktif dengan warna

**4. INTEGRASI DENGAN ASSET**
- Form penilaian risiko di create/edit asset
- Multiple risks per asset
- Dynamic calculation dengan Alpine.js

---

### **ROLE & ACCESS - RISK MANAGEMENT**

| Fitur | Diskominfo | Admin Dinas | OPD | Auditor |
|-------|-----------|-------------|-----|---------|
| CRUD Konfigurasi | ✅ | ❌ | ❌ | ❌ |
| Create Assessment | ✅ | ✅ | ✅ | ❌ |
| View All | ✅ | Dinas only | Dinas only | ✅ (RO) |
| Edit Assessment | ✅ | Own only | Own only | ❌ |
| Delete | ✅ | ❌ | ❌ | ❌ |
| Export | ✅ | ✅ | ✅ | ✅ |

---

### **API ENDPOINTS - RISK MANAGEMENT**

```
# Public
GET /api/risk-matrix/{possibility}/{impact}  - Get besaran & kategori

# Protected
GET    /risk-assessments           - List
POST   /risk-assessments           - Create
GET    /risk-assessments/{id}      - Detail
PUT    /risk-assessments/{id}      - Update
DELETE /risk-assessments/{id}      - Delete (Diskominfo only)

# Diskominfo Only
GET/POST /diskominfo/risk-settings  - CRUD konfigurasi
```

**Dokumentasi Lengkap:**
- 📄 `RISK_MANAGEMENT_DOCUMENTATION.md` - Full documentation
- 📝 `CHANGELOG_RISK_MANAGEMENT.md` - Change log v1.1.0
- 🚀 `DEPLOYMENT_RISK_MANAGEMENT.md` - Deployment guide

---

## 🔧 INSTALLATION & SETUP

### **1. Requirements:**
```
- PHP >= 8.2
- Composer
- Node.js & NPM/Yarn
- MySQL/PostgreSQL
- Git
```

### **2. Installation Steps:**
```bash
# Clone repository
git clone https://github.com/dawwasinha/arise-digital-app.git
cd arise-digital-app

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed --class=KompetensiSeeder

# Storage link
php artisan storage:link

# JWT Secret
php artisan jwt:secret

# Build assets
npm run dev

# Run development server
php artisan serve
```

### **3. Configuration:**
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arise_digital
DB_USERNAME=root
DB_PASSWORD=

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"

# Google OAuth
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/google/callback

# JWT
JWT_SECRET=your-jwt-secret
```

---

## 📝 API ENDPOINTS (Ringkasan)

### **Authentication:**
```
POST   /api/login              - Login
POST   /api/register           - Register
POST   /api/logout             - Logout
POST   /api/refresh            - Refresh token
GET    /api/me                 - Get current user
POST   /api/forgot-password    - Request OTP
POST   /api/verify-otp         - Verify OTP
POST   /api/reset-password     - Reset password
```

### **Asset Barang:**
```
GET    /api/asset-barang                    - List asset barang
POST   /api/asset-barang                    - Create asset barang
GET    /api/asset-barang/{id}               - Show detail
PUT    /api/asset-barang/{id}               - Update
DELETE /api/asset-barang/{id}               - Delete
POST   /api/asset-barang/{id}/approve       - Approve
POST   /api/asset-barang/{id}/reject        - Reject
POST   /api/asset-barang/{id}/maintenance/start    - Start maintenance
POST   /api/asset-barang/{id}/maintenance/complete - Complete maintenance
POST   /api/asset-barang/{id}/decommission/propose - Propose decommission
POST   /api/asset-barang/{id}/decommission/approve - Approve decommission
POST   /api/asset-barang/{id}/disposal/propose     - Propose disposal
POST   /api/asset-barang/{id}/disposal/approve     - Approve disposal
```

### **Asset SDM:**
```
GET    /api/asset-sdm                       - List asset SDM
POST   /api/asset-sdm                       - Create asset SDM
GET    /api/asset-sdm/{id}                  - Show detail
PUT    /api/asset-sdm/{id}                  - Update
DELETE /api/asset-sdm/{id}                  - Delete
(+ endpoints approval, maintenance, decommission, disposal sama seperti asset barang)
```

### **Master Data:**
```
GET    /api/lokasi            - List lokasi
GET    /api/vendors           - List vendor
GET    /api/roles             - List roles
GET    /api/dinas             - List dinas
GET    /api/unit-kerja        - List unit kerja
GET    /api/sub-kategori      - List sub kategori
```

---

## 🎓 BEST PRACTICES

### **1. Security:**
- Always use HTTPS in production
- Enable CSRF protection
- Sanitize user inputs
- Use prepared statements (Eloquent ORM)
- Implement rate limiting
- Strong password policy
- Regular security audits

### **2. Performance:**
- Use database indexing
- Implement caching (Redis)
- Optimize queries (eager loading)
- Use queue for heavy tasks
- Compress assets
- CDN for static files

### **3. Code Quality:**
- Follow PSR standards
- Use Laravel best practices
- Write unit tests
- Code documentation
- Use version control (Git)
- Code review process

### **4. Maintenance:**
- Regular backups
- Database optimization
- Log monitoring
- Error tracking (Sentry)
- Performance monitoring
- Security updates

---

## 📞 SUPPORT & DOCUMENTATION

### **Resources:**
- **Laravel Documentation:** https://laravel.com/docs
- **API Documentation:** `/api-docs` atau `/swagger`
- **Risk Management Documentation:** `RISK_MANAGEMENT_DOCUMENTATION.md`
- **Risk Management Changelog:** `CHANGELOG_RISK_MANAGEMENT.md`
- **Internal Wiki:** (if available)
- **Issue Tracker:** GitHub Issues
- **Email Support:** support@example.com

---

## 📄 LICENSE
This project is proprietary software developed for government use.

---

## 👥 CONTRIBUTORS
- Development Team: Arise Digital
- Project Manager: [Name]
- Lead Developer: [Name]
- Backend Developer: [Name]
- Frontend Developer: [Name]

---

**Last Updated:** November 20, 2025 (Risk Management v1.1.0)
**Version:** 1.1.0
**Status:** Production Ready

---

*Sistem ini adalah enterprise-level asset management system untuk pemerintahan dengan fokus pada Security, Scalability, Auditability, User Experience, dan Compliance.*
