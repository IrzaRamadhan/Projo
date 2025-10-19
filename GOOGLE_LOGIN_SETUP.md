# 🎯 Google Login - Quick Start Guide

## ✅ Setup Selesai!

Project Anda sudah dikonfigurasi untuk Google Login dengan detail berikut:

### 🔑 Credentials (Sudah Dikonfigurasi)
```
Client ID: 148176753537-a1vkcnq446eu793mg22ed6gsk9ja799c.apps.googleusercontent.com
Client Secret: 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
Redirect URL: http://127.0.0.1:8000/google/callback
```

## 🚀 Cara Test

### 1. Start Laravel Server
```bash
php artisan serve
```

### 2. Test dengan Browser
Buka salah satu URL berikut:

**Test Page (Recommended):**
```
http://127.0.0.1:8000/test-google-login.html
```

**Direct Login:**
```
http://127.0.0.1:8000/google/redirect
```

### 3. Flow Login
1. Klik "Login with Google"
2. Pilih/login dengan akun Google
3. Authorize aplikasi
4. Otomatis redirect ke callback
5. Dapat JWT token + user info

## 📍 Endpoints

### Web Routes
```
GET  /google/redirect    → Redirect ke Google OAuth
GET  /google/callback    → Handle callback dari Google
```

### API Routes
```
GET  /api/google/redirect    → Redirect ke Google OAuth
GET  /api/google/callback    → Handle callback dari Google
```

## 📦 Response Format

### Success
```json
{
    "status": "success",
    "message": "Login with Google successful",
    "access_token": "eyJ0eXAiOiJKV1QiLCJh...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "google_id": "1234567890",
        "avatar": "https://lh3.googleusercontent.com/...",
        "role_id": 1,
        "status": "Active"
    }
}
```

## 🔧 Yang Sudah Dikerjakan

1. ✅ Install Laravel Socialite
2. ✅ Konfigurasi Google OAuth credentials di `.env`
3. ✅ Update `config/services.php`
4. ✅ Migration menambah kolom `google_id` dan `avatar`
5. ✅ Update User model untuk Google fields
6. ✅ Buat GoogleAuthController dengan 2 methods:
   - `redirectToGoogle()` - redirect ke Google
   - `handleGoogleCallback()` - handle callback
7. ✅ Tambah routes di `web.php` dan `api.php`
8. ✅ Buat test page HTML di `public/test-google-login.html`
9. ✅ Dokumentasi lengkap di `GOOGLE_LOGIN_INTEGRATION.md`

## 🎯 Features

### Auto User Creation
- User baru otomatis dibuat saat login pertama kali
- Username di-generate dari email
- Default role: OPD
- Avatar dari Google disimpan
- Status: Active

### Existing User Support
- Jika email sudah ada, login ke akun existing
- Google ID dan avatar di-update jika belum ada
- Bisa login via Google atau email/password

### Security
- JWT token authentication
- Token expires dalam 60 menit
- Stateless API authentication
- Google ID dan email unique

## 📱 Integrasi Frontend

### React/Vue/Angular
```javascript
// Redirect ke Google login
window.location.href = 'http://127.0.0.1:8000/google/redirect';

// Atau gunakan popup window untuk better UX
const width = 500;
const height = 600;
const left = (screen.width - width) / 2;
const top = (screen.height - height) / 2;

const popup = window.open(
  'http://127.0.0.1:8000/google/redirect',
  'google-login',
  `width=${width},height=${height},left=${left},top=${top}`
);
```

### Handle Response
Setelah callback, simpan token dan redirect:
```javascript
// Parse response
const { access_token, user } = response.data;

// Simpan token
localStorage.setItem('auth_token', access_token);
localStorage.setItem('user', JSON.stringify(user));

// Redirect ke dashboard
window.location.href = '/dashboard';
```

## 🐛 Troubleshooting

### Error: "redirect_uri_mismatch"
**Solusi:** Pastikan redirect URL di Google Cloud Console sama dengan `.env`

### Error: "No roles available"
**Solusi:** Run seeder untuk roles
```bash
php artisan db:seed --class=RoleSeeder
```

### User tidak mendapat token
**Solusi:** Check JWT secret di `.env` dan pastikan JWT package terkonfigurasi

## 📖 Dokumentasi Lengkap

Lihat `GOOGLE_LOGIN_INTEGRATION.md` untuk dokumentasi lengkap dengan:
- Detail konfigurasi
- Security features
- Frontend integration examples
- Troubleshooting lengkap
- Deployment checklist

## 🎉 Ready to Use!

Project Anda sudah siap untuk Google Login. Test dengan:

```bash
# Start server
php artisan serve

# Buka browser
http://127.0.0.1:8000/test-google-login.html
```

Selamat mencoba! 🚀
