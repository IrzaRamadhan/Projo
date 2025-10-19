# Google Login Integration - Arise Digital App

## 📋 Deskripsi
Integrasi Google OAuth 2.0 untuk autentikasi menggunakan Laravel Socialite. User dapat login menggunakan akun Google mereka dan sistem akan otomatis membuat akun baru atau menggunakan akun yang sudah ada.

## 🔧 Konfigurasi

### Environment Variables
Sudah dikonfigurasi di `.env`:
```env
GOOGLE_CLIENT_ID=148176753537-a1vkcnq446eu793mg22ed6gsk9ja799c.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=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
GOOGLE_REDIRECT_URL=http://127.0.0.1:8000/google/callback
```

### Database Changes
Migration sudah ditambahkan untuk kolom:
- `google_id` (nullable, unique) - Menyimpan Google User ID
- `avatar` (nullable) - Menyimpan URL foto profil dari Google
- `password` (nullable) - Password menjadi nullable untuk user yang login via Google

## 🚀 Cara Menggunakan

### 1. Frontend Flow (Recommended)
Untuk integrasi dengan frontend (React/Vue/etc):

```javascript
// Redirect user ke Google OAuth
window.location.href = 'http://127.0.0.1:8000/google/redirect';

// Atau menggunakan API endpoint
window.location.href = 'http://127.0.0.1:8000/api/google/redirect';
```

Setelah user authorize di Google, mereka akan diarahkan ke callback URL dan mendapat response JSON dengan token JWT.

### 2. Test dengan Browser
1. Buka browser dan akses: `http://127.0.0.1:8000/google/redirect`
2. Login dengan akun Google Anda
3. Authorize aplikasi
4. Anda akan diarahkan ke callback URL dengan response JSON berisi:
   - JWT token
   - User information
   - Token expiration time

### 3. Response Format

**Success Response:**
```json
{
    "status": "success",
    "message": "Login with Google successful",
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
        "id": 1,
        "name": "John Doe",
        "username": "john",
        "email": "john@example.com",
        "google_id": "1234567890",
        "avatar": "https://lh3.googleusercontent.com/...",
        "role_id": 1,
        "status": "Active",
        "created_at": "2025-10-19T12:00:00.000000Z",
        "updated_at": "2025-10-19T12:00:00.000000Z"
    }
}
```

**Error Response:**
```json
{
    "status": "error",
    "message": "Failed to authenticate with Google",
    "error": "Error details here"
}
```

## 📍 Available Endpoints

### Web Routes
```
GET  /google/redirect    - Redirect ke Google OAuth consent screen
GET  /google/callback    - Handle callback dari Google
```

### API Routes
```
GET  /api/google/redirect    - Redirect ke Google OAuth consent screen
GET  /api/google/callback    - Handle callback dari Google
```

## 🔐 Security Features

1. **Stateless Authentication**: Menggunakan `stateless()` untuk API-based authentication
2. **JWT Token**: Token JWT yang expire dalam 60 menit (configurable)
3. **Unique Constraints**: Email dan Google ID harus unique
4. **Password Nullable**: User Google tidak perlu password, tetapi bisa set password manual jika ingin login dengan email/password juga

## 📊 User Flow

### New User (Belum Pernah Login)
1. User klik "Login with Google"
2. Redirect ke Google OAuth
3. User authorize
4. Sistem create user baru dengan:
   - Name dari Google
   - Email dari Google
   - Google ID
   - Avatar dari Google
   - Username di-generate dari email
   - Role default: OPD
   - Status: Active
5. Return JWT token

### Existing User (Sudah Ada Akun)
1. User klik "Login with Google"
2. Redirect ke Google OAuth
3. User authorize
4. Sistem cek existing user by:
   - Google ID, atau
   - Email
5. Update Google ID dan Avatar jika belum ada
6. Return JWT token

## 🛠️ Integration dengan Frontend

### React Example
```jsx
import React from 'react';

function LoginPage() {
  const handleGoogleLogin = () => {
    // Save current URL untuk redirect setelah login
    localStorage.setItem('redirectUrl', window.location.pathname);
    
    // Redirect ke Google OAuth
    window.location.href = 'http://127.0.0.1:8000/google/redirect';
  };

  return (
    <div>
      <button onClick={handleGoogleLogin}>
        Login with Google
      </button>
    </div>
  );
}

// Handle callback di component terpisah
function GoogleCallback() {
  useEffect(() => {
    // Parse response dari URL atau dari API
    // Save token ke localStorage
    // Redirect ke dashboard
  }, []);
}
```

### Vue Example
```vue
<template>
  <div>
    <button @click="handleGoogleLogin">
      Login with Google
    </button>
  </div>
</template>

<script>
export default {
  methods: {
    handleGoogleLogin() {
      // Save current route
      localStorage.setItem('redirectUrl', this.$route.path);
      
      // Redirect ke Google OAuth
      window.location.href = 'http://127.0.0.1:8000/google/redirect';
    }
  }
}
</script>
```

## 🧪 Testing

### Manual Testing
```bash
# 1. Start Laravel server
php artisan serve

# 2. Open browser dan akses
http://127.0.0.1:8000/google/redirect

# 3. Login dengan Google account
# 4. Check response JSON
```

### Postman Testing
Sayangnya, Google OAuth flow tidak bisa ditest sepenuhnya via Postman karena memerlukan browser interaction. Gunakan browser untuk testing.

## 📝 Notes

1. **Username Generation**: Jika email adalah `john.doe@gmail.com`, username akan menjadi `john.doe`. Jika sudah ada, akan ditambah counter (john.doe1, john.doe2, dst)

2. **Default Role**: User baru akan mendapat role "OPD" secara default. Ubah di `GoogleAuthController` jika ingin role berbeda.

3. **Password**: User yang login via Google tidak memiliki password. Mereka hanya bisa login via Google. Jika ingin enable email/password login juga, user harus set password manual via profile settings.

4. **Avatar**: Avatar disimpan sebagai URL yang pointing ke Google's CDN. Tidak di-download ke server.

5. **Session**: Menggunakan JWT token untuk authentication, bukan Laravel session.

## 🔄 Mengubah Konfigurasi

### Mengubah Default Role
Edit file `app/Http/Controllers/Api/GoogleAuthController.php`:
```php
// Ganti 'OPD' dengan role yang diinginkan
$defaultRole = Role::where('name', 'Diskominfo')->first() ?? Role::first();
```

### Mengubah Token Expiration
Edit file `config/jwt.php`:
```php
'ttl' => 60, // dalam menit
```

### Mengubah Redirect URL
Update `.env`:
```env
GOOGLE_REDIRECT_URL=https://yourdomain.com/google/callback
```

Jangan lupa update juga di Google Cloud Console!

## ⚠️ Troubleshooting

### Error: "redirect_uri_mismatch"
- Pastikan `GOOGLE_REDIRECT_URL` di `.env` sama persis dengan yang dikonfigurasi di Google Cloud Console
- Cek juga protocol (http vs https)

### Error: "No roles available"
- Pastikan tabel `roles` sudah ada data
- Jalankan seeder: `php artisan db:seed --class=RoleSeeder`

### User tidak bisa login dengan email/password setelah Google login
- Normal behavior. User Google tidak punya password
- Buat fitur "Set Password" di profile settings jika diperlukan

## 📚 Resources

- [Laravel Socialite Documentation](https://laravel.com/docs/11.x/socialite)
- [Google OAuth 2.0 Documentation](https://developers.google.com/identity/protocols/oauth2)
- [JWT Auth Documentation](https://jwt-auth.readthedocs.io/)

## ✅ Checklist Deployment

Sebelum deploy ke production:

- [ ] Update `GOOGLE_REDIRECT_URL` ke production URL
- [ ] Update Google Cloud Console dengan production redirect URL
- [ ] Set `APP_ENV=production` di `.env`
- [ ] Enable HTTPS untuk secure OAuth flow
- [ ] Test Google login di production environment
- [ ] Setup error logging untuk OAuth failures
- [ ] Implement rate limiting untuk prevent abuse
