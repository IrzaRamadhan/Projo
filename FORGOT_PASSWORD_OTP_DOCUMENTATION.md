# Dokumentasi Sistem Lupa Password dengan OTP

## Ringkasan
Sistem lupa password dengan verifikasi OTP (One-Time Password) yang lengkap dengan fitur:
- Pengiriman OTP via email
- Validasi OTP dengan batas waktu 5 menit
- Pembatasan pengiriman ulang OTP setiap 1 menit
- Reset password dengan konfirmasi

## Perubahan Database

### Migration: `2025_10_09_012714_create_users_table.php`

Ditambahkan 3 kolom baru pada tabel `users`:

```php
$table->string('otp_code', 6)->nullable();
$table->timestamp('otp_expires_at')->nullable();
$table->timestamp('otp_last_sent_at')->nullable();
```

- `otp_code`: Menyimpan kode OTP 6 digit
- `otp_expires_at`: Timestamp kadaluarsa OTP (5 menit dari waktu pengiriman)
- `otp_last_sent_at`: Timestamp pengiriman OTP terakhir (untuk pembatasan 1 menit)

## Flow Sistem

### 1. Request OTP (`/forgot-password`)
- User memasukkan email
- Sistem mengecek apakah email terdaftar
- Jika tidak terdaftar: Error "Email tidak ditemukan"
- Jika sudah pernah kirim OTP < 1 menit yang lalu: Error dengan sisa waktu tunggu
- Generate OTP 6 digit random
- Simpan OTP ke database dengan:
  - `otp_code`: Kode OTP
  - `otp_expires_at`: Waktu sekarang + 5 menit
  - `otp_last_sent_at`: Waktu sekarang
- Kirim email dengan kode OTP
- Redirect ke halaman verifikasi OTP

### 2. Verifikasi OTP (`/verify-otp`)
- User memasukkan kode OTP 6 digit
- Sistem validasi:
  - Email harus valid
  - OTP harus ada di database
  - OTP belum kadaluarsa (< 5 menit)
  - OTP harus cocok dengan yang tersimpan
- Jika valid:
  - Hapus OTP dari database (set null)
  - Set session `otp_verified` = true
  - Redirect ke halaman reset password
- Jika invalid: Tampilkan error

### 3. Reset Password (`/reset-password-form`)
- User memasukkan password baru dan konfirmasi
- Sistem validasi:
  - Session harus valid (ada `email` dan `otp_verified`)
  - Password minimal 8 karakter
  - Password dan konfirmasi harus sama
- Update password user
- Hapus session
- Redirect ke login dengan pesan sukses

## Routes

### Public Routes (Tidak perlu login)

```php
// Halaman form forgot password
GET /forgot-password -> AuthController@forgotPassword

// Kirim OTP ke email
POST /send-otp -> AuthController@sendOtp

// Halaman form verifikasi OTP
GET /verify-otp -> AuthController@verifyOtpForm

// Proses verifikasi OTP
POST /verify-otp -> AuthController@verifyOtp

// Kirim ulang OTP
POST /resend-otp -> AuthController@resendOtp

// Halaman form reset password
GET /reset-password-form -> AuthController@resetPasswordForm

// Proses reset password
POST /reset-password -> AuthController@resetPasswordPost
```

## Controller Methods

### `AuthController`

#### `sendOtp(Request $request)`
Mengirim kode OTP ke email user
- Validasi email
- Cek email di database
- Cek pembatasan waktu kirim ulang (1 menit)
- Generate OTP 6 digit
- Simpan OTP ke database
- Kirim email
- Redirect ke halaman verifikasi OTP

#### `verifyOtpForm(Request $request)`
Menampilkan form verifikasi OTP
- Ambil email dari session
- Jika session kosong, redirect ke forgot password

#### `verifyOtp(Request $request)`
Memverifikasi kode OTP yang dimasukkan user
- Validasi email dan OTP
- Cek OTP di database
- Cek expiry time
- Cek kecocokan kode
- Jika valid: hapus OTP, set session, redirect ke reset password
- Jika invalid: tampilkan error

#### `resetPasswordForm(Request $request)`
Menampilkan form reset password
- Validasi session (email dan otp_verified)
- Jika invalid, redirect ke forgot password

#### `resetPasswordPost(Request $request)`
Memproses reset password
- Validasi email, password, dan konfirmasi
- Validasi session
- Update password user
- Hapus session
- Redirect ke login

#### `resendOtp(Request $request)`
Mengirim ulang kode OTP
- Memanggil method `sendOtp()`

## Views

### 1. `resources/views/auth/forgot-password.blade.php`
Form untuk memasukkan email

### 2. `resources/views/auth/verify-otp.blade.php`
Form untuk memasukkan kode OTP 6 digit
- Auto-format input (hanya angka)
- Countdown timer 60 detik untuk tombol kirim ulang
- Tombol kirim ulang dengan AJAX

### 3. `resources/views/auth/reset-password.blade.php`
Form untuk memasukkan password baru
- Toggle show/hide password
- Validasi konfirmasi password
- Minimal 8 karakter

### 4. `resources/views/emails/otp.blade.php`
Email template untuk kode OTP
- Menampilkan kode OTP besar dan jelas
- Informasi bahwa kode berlaku 5 menit
- Peringatan keamanan

## Fitur Keamanan

### 1. OTP Expiry (5 menit)
```php
$user->otp_expires_at = Carbon::now()->addMinutes(5);
```

### 2. Rate Limiting (1 menit)
```php
if ($user->otp_last_sent_at && $user->otp_last_sent_at->gt(Carbon::now()->subMinute())) {
    $remainingSeconds = $user->otp_last_sent_at->diffInSeconds(Carbon::now()->subMinute());
    return redirect()->back()->withErrors(['email' => "Mohon tunggu {$remainingSeconds} detik..."]);
}
```

### 3. Session Validation
Setiap step memvalidasi session untuk memastikan user melalui proses yang benar:
```php
if (!session('email') || !session('otp_verified')) {
    return redirect()->route('forgot-password')->withErrors(['error' => 'Session invalid']);
}
```

### 4. OTP Cleared After Verification
OTP dihapus setelah berhasil diverifikasi untuk mencegah reuse:
```php
$user->otp_code = null;
$user->otp_expires_at = null;
$user->save();
```

### 5. Password Hidden
OTP code disembunyikan dalam model User:
```php
protected $hidden = [
    'password',
    'remember_token',
    'otp_code',
];
```

## Testing Flow

### Test 1: Request OTP dengan email tidak terdaftar
1. Buka `/forgot-password`
2. Masukkan email yang tidak terdaftar
3. Klik "Kirim Kode OTP"
4. Harus muncul error: "Email tidak ditemukan"

### Test 2: Request OTP dengan email terdaftar
1. Buka `/forgot-password`
2. Masukkan email yang terdaftar
3. Klik "Kirim Kode OTP"
4. Harus redirect ke `/verify-otp`
5. Cek email, harus ada kode OTP

### Test 3: Verifikasi OTP yang salah
1. Di halaman verify OTP
2. Masukkan kode OTP yang salah
3. Harus muncul error: "Kode OTP tidak sesuai"

### Test 4: Verifikasi OTP yang benar
1. Di halaman verify OTP
2. Masukkan kode OTP yang benar (dari email)
3. Harus redirect ke `/reset-password-form`

### Test 5: Reset password
1. Di halaman reset password
2. Masukkan password baru (minimal 8 karakter)
3. Konfirmasi password
4. Klik "Reset Password"
5. Harus redirect ke `/login` dengan pesan sukses

### Test 6: Rate limiting (1 menit)
1. Request OTP
2. Langsung request OTP lagi
3. Harus muncul error dengan countdown sisa waktu

### Test 7: OTP Expiry (5 menit)
1. Request OTP
2. Tunggu lebih dari 5 menit
3. Masukkan kode OTP
4. Harus muncul error: "Kode OTP telah kadaluarsa"

### Test 8: Kirim ulang OTP
1. Di halaman verify OTP
2. Tunggu countdown 60 detik selesai
3. Klik "Kirim Ulang Kode OTP"
4. Harus menerima email baru dengan kode OTP baru

## Konfigurasi Email

Untuk testing lokal, gunakan mailtrap atau mailhog.

### Option 1: Mailtrap (Recommended untuk development)
Update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@arise.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Option 2: Gmail (Untuk production)
Update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_gmail@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@arise.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Note**: Untuk Gmail, gunakan App Password, bukan password biasa.

### Option 3: Log (Untuk development tanpa email)
Tetap gunakan yang sekarang di `.env`:
```env
MAIL_MAILER=log
```
Email akan disimpan di `storage/logs/laravel.log`

## Catatan Penting

1. **Session Storage**: Pastikan `SESSION_DRIVER` di `.env` diset dengan benar (database, file, atau redis)
2. **Mail Configuration**: Pastikan konfigurasi email sudah benar agar OTP bisa terkirim
3. **Database Migration**: Jalankan `php artisan migrate:fresh --seed` untuk update database
4. **Security**: Di production, pertimbangkan menambahkan CAPTCHA untuk mencegah spam
5. **Monitoring**: Log setiap pengiriman OTP untuk monitoring dan debugging

## Troubleshooting

### Email tidak terkirim
- Cek konfigurasi MAIL di `.env`
- Cek log di `storage/logs/laravel.log`
- Test dengan `php artisan tinker` dan `Mail::raw('test', function($msg) { $msg->to('email@test.com'); });`

### Session tidak tersimpan
- Cek SESSION_DRIVER di `.env`
- Cek permission folder `storage/framework/sessions`
- Jalankan `php artisan session:table` dan `php artisan migrate` jika pakai database session

### OTP tidak ter-generate
- Cek apakah PHP random_int() berfungsi
- Cek log error di `storage/logs/laravel.log`

## File yang Dimodifikasi/Dibuat

### Modified:
1. `database/migrations/2025_10_09_012714_create_users_table.php`
2. `app/Models/User.php`
3. `app/Http/Controllers/AuthController.php`
4. `routes/web.php`
5. `resources/views/auth/forgot-password.blade.php`
6. `resources/views/auth/reset-password.blade.php`
7. `resources/views/auth/login.blade.php`

### Created:
1. `resources/views/auth/verify-otp.blade.php`
2. `resources/views/emails/otp.blade.php`

---

**Created by**: Arise Digital Development Team
**Date**: October 20, 2025
