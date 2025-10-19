# Login dengan Google - Setup Guide

## ✅ Setup Selesai!

Login dengan Google sudah berhasil dikonfigurasi di aplikasi Anda.

## 📋 Yang Sudah Dikonfigurasi:

### 1. Package Terinstall
- ✅ Laravel Socialite v5.23.0

### 2. Konfigurasi
- ✅ Google credentials di `.env`:
  ```
  GOOGLE_CLIENT_ID=148176753537-a1vkcnq446eu793mg22ed6gsk9ja799c.apps.googleusercontent.com
  GOOGLE_CLIENT_SECRET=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
  GOOGLE_REDIRECT_URL=http://127.0.0.1:8000/google/callback
  ```

- ✅ Config di `config/services.php` sudah ditambahkan

### 3. Database
- ✅ Migration untuk kolom `google_id` dan `avatar` sudah dijalankan
- ✅ User model sudah di-update dengan fillable fields

### 4. Controller & Routes
- ✅ GoogleController dibuat di `app/Http/Controllers/Auth/GoogleController.php`
- ✅ Routes Google OAuth sudah ditambahkan:
  - `/auth/google` - Redirect ke Google OAuth
  - `/google/callback` - Handle callback dari Google

### 5. View
- ✅ Tombol "Login with Google" sudah ditambahkan di halaman login

## 🚀 Cara Menggunakan:

1. **Jalankan server development:**
   ```bash
   php artisan serve
   ```

2. **Akses halaman login:**
   ```
   http://127.0.0.1:8000/login
   ```

3. **Klik tombol "Login with Google"**

4. **Login dengan akun Google Anda**

## 🔧 Cara Kerja:

1. User klik tombol "Login with Google"
2. Redirect ke halaman OAuth Google
3. User login dengan Google
4. Google redirect kembali ke `/google/callback`
5. System akan:
   - ✅ Cek apakah user dengan `google_id` sudah ada → Login
   - ✅ Cek apakah `email` sudah terdaftar → Update `google_id` & Login
   - ✅ Jika belum ada → Buat user baru & Login

## 📝 Catatan Penting:

### Default Role
Di `GoogleController`, default role ID untuk user baru adalah `1`. 
Pastikan untuk menyesuaikan dengan role yang ada di database Anda:

```php
$defaultRoleId = 1; // Ganti dengan ID role yang sesuai
```

### Username Generation
Username dibuat otomatis dari email Google:
- Email: `john.doe@gmail.com` → Username: `john.doe`
- Jika username sudah ada, akan ditambahkan angka: `john.doe1`, `john.doe2`, dst.

### Password
User yang login via Google akan mendapatkan random password yang di-hash.
Mereka tidak perlu tahu password ini karena login via Google.

### Email Verification
Email otomatis terverifikasi (`email_verified_at`) karena sudah diverifikasi oleh Google.

## 🔒 Security:

- ✅ HTTPS wajib untuk production
- ✅ Jangan commit `.env` ke repository
- ✅ Google Client Secret harus dijaga kerahasiaannya
- ✅ Untuk production, update `GOOGLE_REDIRECT_URL` ke domain production

## 🐛 Troubleshooting:

### Error: "Gagal login dengan Google"
- Cek apakah Google credentials benar
- Pastikan redirect URL di Google Console sama dengan di `.env`
- Cek internet connection

### Error: "Role not found"
- Update `$defaultRoleId` di `GoogleController`
- Pastikan role dengan ID tersebut ada di database

### User tidak bisa login
- Cek apakah migration sudah dijalankan
- Cek apakah kolom `google_id` dan `avatar` ada di tabel users

## 📚 Dokumentasi:

- Laravel Socialite: https://laravel.com/docs/11.x/socialite
- Google OAuth: https://developers.google.com/identity/protocols/oauth2
