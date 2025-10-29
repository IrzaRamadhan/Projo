# Change Log Feature Documentation

## Overview
Fitur Change Log menampilkan riwayat semua aktivitas dan perubahan yang terjadi dalam sistem berdasarkan data dari tabel `user_logs`.

**Role-Based Access Control**: 
- **Diskominfo** dapat melihat semua changelog dari semua user
- **User lainnya** hanya dapat melihat changelog milik mereka sendiri

## Role-Based Filtering

### Role Permissions:
1. **Diskominfo (role_id: 1)** - Dapat melihat SEMUA changelog dari semua user
2. **OPD (role_id: 2)** - Hanya dapat melihat changelog milik sendiri
3. **Verifikator (role_id: 3)** - Hanya dapat melihat changelog milik sendiri
4. **Auditor (role_id: 4)** - Hanya dapat melihat changelog milik sendiri
5. **Admin Dinas (role_id: 5)** - Hanya dapat melihat changelog milik sendiri
6. **Staff Dinas (role_id: 6)** - Hanya dapat melihat changelog milik sendiri

### Visual Indicators:
- **Badge "Scope: All Users"** (Green) - Untuk Diskominfo
- **Badge "Scope: My Activity"** (Blue) - Untuk semua user lainnya

## Files Created

### Controller
- **app/Http/Controllers/ChangeLogController.php**
  - `index()` - Menampilkan daftar changelog dengan filter dan pencarian
  - `show($id)` - Menampilkan detail lengkap dari satu log entry

### Views
- **resources/views/changelog/index.blade.php**
  - Tampilan utama changelog dengan timeline design
  - Filter berdasarkan action type, status, dan tanggal
  - Search berdasarkan deskripsi atau nama user
  - Pagination

- **resources/views/changelog/show.blade.php**
  - Detail lengkap dari satu log entry
  - Menampilkan informasi user, aksi, status, verifikasi, metadata, dll

### Routes
Added to `routes/web.php`:
```php
Route::get('/changelog', [App\Http\Controllers\ChangeLogController::class, 'index'])->name('changelog.index');
Route::get('/changelog/{id}', [App\Http\Controllers\ChangeLogController::class, 'show'])->name('changelog.show');
```

### Header Menu
Updated `resources/views/partials/header.blade.php`:
- Changed "ChangLog" menu item dari `javascript:void(0)` menjadi `{{ route('changelog.index') }}`
- Menu sekarang aktif dan dapat diklik dari dropdown profil user

## Features

### 1. Timeline View
- Visual timeline yang menampilkan riwayat perubahan secara kronologis
- Badge berwarna untuk setiap tipe aksi:
  - **Create** - Green (Success)
  - **Update** - Blue (Info)
  - **Delete** - Red (Danger)
  - **Export** - Primary
  - **Import** - Warning

### 2. Filtering
- Filter berdasarkan:
  - Action Type (create, update, delete, export, import)
  - Status (pending, approved, rejected)
  - Date Range (start date - end date)

### 3. Search
- Pencarian berdasarkan:
  - Deskripsi log
  - Nama user yang melakukan aksi

### 4. Detail Information
Setiap log entry menampilkan:
- User yang melakukan aksi (dengan avatar initial)
- Timestamp (relative dan absolute)
- Action type dan status
- Deskripsi lengkap
- Target model (jika ada)
- IP Address
- User Agent
- HTTP Method dan URL
- Metadata (jika ada)
- Informasi verifikasi (jika memerlukan verifikasi)

### 5. Pagination
- 25 items per page
- Full pagination controls dengan Laravel pagination

## Database
Menggunakan tabel `user_logs` dengan kolom:
- `id`
- `user_id` - User yang melakukan aksi
- `action_type` - Tipe aksi (create, update, delete, dll)
- `target_type` - Model yang menjadi target
- `target_id` - ID dari target model
- `description` - Deskripsi aksi
- `meta` - Metadata tambahan (JSON)
- `ip_address` - IP user
- `user_agent` - Browser/device info
- `method` - HTTP method
- `url` - URL endpoint
- `requires_verification` - Flag apakah butuh verifikasi
- `status` - Status (pending, approved, rejected)
- `verified_at` - Waktu verifikasi
- `verified_by` - User yang memverifikasi
- `verification_note` - Catatan verifikasi
- `created_at`
- `updated_at`

## Access
Menu dapat diakses melalui:
1. **Header Dropdown** - Klik pada user profile → "Change Log"
2. **Direct URL** - `/changelog`

## Permissions
- Fitur ini accessible untuk semua authenticated users
- Menggunakan middleware `auth`
- **Role-based filtering** diterapkan otomatis:
  - Diskominfo: Melihat semua logs
  - User lainnya: Hanya melihat logs milik sendiri
- User tidak dapat mengakses detail log yang bukan miliknya (akan mendapat error 403), kecuali Diskominfo

## UI/UX
- Modern timeline design
- Responsive layout
- Color-coded badges untuk visual clarity
- Collapsible metadata untuk menghemat space
- Clean and professional appearance
- Bootstrap 5 components

## Future Enhancements (Optional)
- Real-time updates dengan WebSocket
- Export changelog ke PDF/Excel
- Advanced filtering (filter by user role, department, etc.)
- Activity charts dan statistics
- Email notifications untuk critical changes
