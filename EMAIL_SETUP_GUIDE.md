# 📧 Setup Email dengan Gmail SMTP untuk Arise Digital App

## ✅ Konfigurasi Email Sudah Diperbarui

Email template OTP sudah dibuat dengan:
- ✨ Standalone HTML (tidak pakai extend)
- 🎨 Inline CSS untuk kompatibilitas email client
- 📱 Responsive design untuk mobile dan desktop
- 🔒 Security information dan warning
- 💌 Professional gradient design

---

## 🔐 Cara Mendapatkan App Password Gmail

### Step 1: Enable 2-Step Verification
1. Buka https://myaccount.google.com/security
2. Scroll ke **"2-Step Verification"**
3. Klik dan ikuti instruksi untuk mengaktifkannya
4. Verifikasi dengan nomor HP Anda

### Step 2: Generate App Password
1. Setelah 2-Step Verification aktif, kembali ke https://myaccount.google.com/security
2. Scroll ke **"2-Step Verification"**
3. Di bagian bawah, klik **"App passwords"**
4. Jika diminta, login ulang
5. Di dropdown:
   - **Select app**: Pilih "Mail"
   - **Select device**: Pilih "Other (Custom name)"
   - Ketik nama: **"Arise Digital App"**
6. Klik **Generate**
7. **📋 Copy 16-digit password** (format: xxxx xxxx xxxx xxxx)

---

## 📝 Update File .env

Setelah dapat App Password, update file `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com          # ← Ganti dengan email Gmail Anda
MAIL_PASSWORD=xxxx xxxx xxxx xxxx           # ← Ganti dengan App Password (16 digit)
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@arisedigital.com"
MAIL_FROM_NAME="Arise Digital"
```

### Contoh:
```env
MAIL_USERNAME=johndoe@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
```

⚠️ **PENTING**: 
- Gunakan App Password, BUKAN password Gmail biasa
- Hapus spasi di App Password (atau biarkan, Laravel handle otomatis)
- Jangan commit file .env ke Git (sudah ada di .gitignore)

---

## 🧪 Testing Email

### Test 1: Preview Email Template (Tanpa Kirim)
Buka browser dan akses:
```
http://localhost:8000/preview-otp-email
```
Ini akan menampilkan email template OTP di browser tanpa mengirim email.

### Test 2: Test Kirim Email Sederhana
```
http://localhost:8000/test-email?to=your-email@gmail.com
```
Ganti `your-email@gmail.com` dengan email Anda.

**Expected Response (Success):**
```json
{
  "success": true,
  "message": "Email berhasil dikirim ke your-email@gmail.com",
  "note": "Cek inbox atau spam folder Anda"
}
```

### Test 3: Test Kirim Email OTP
```
http://localhost:8000/send-test-otp?to=your-email@gmail.com
```

**Expected Response (Success):**
```json
{
  "success": true,
  "message": "Email OTP berhasil dikirim ke your-email@gmail.com",
  "otp": "123456",
  "note": "Cek inbox atau spam folder Anda"
}
```

### Test 4: Via Artisan Tinker
```bash
php artisan tinker

# Kirim test email
Mail::raw('Test email dari Arise Digital App', function($message) {
    $message->to('recipient@example.com')
            ->subject('Test Email');
});

# Cek jika ada error
# Jika berhasil: akan return null atau true
# Jika gagal: akan muncul error message
```

### Test 5: Full Flow Forgot Password
1. Buka http://localhost:8000/forgot-password
2. Masukkan email yang terdaftar di database
3. Klik "Kirim Kode OTP"
4. Cek inbox email Anda untuk melihat email OTP yang cantik!

---

## 🎨 Fitur Email Template OTP

Email template yang sudah dibuat memiliki:

### ✨ Design Features
- **Standalone HTML** - Tidak menggunakan extend, semua dalam 1 file
- **Inline CSS** - Kompatibel dengan semua email client
- **Gradient Header** - Modern dengan warna ungu gradient
- **Large OTP Code** - 48px font dengan letter spacing, mudah dibaca
- **Responsive** - Auto-adjust untuk mobile dan desktop
- **Warning Box** - Informasi keamanan dengan warna kuning
- **Info Box** - Tips keamanan dengan warna biru
- **Professional Footer** - Dengan social links dan copyright

### 📱 Compatibility
- ✅ Gmail (Web & Mobile)
- ✅ Outlook
- ✅ Yahoo Mail
- ✅ Apple Mail
- ✅ Mobile Clients

### 🔒 Security Information
- ⏱️ Expiry time (5 menit)
- 🚫 Warning jangan share kode
- 💡 Tips keamanan password
- 📧 Contact support link

---

## 🔍 Troubleshooting

### Error: "Authentication failed"
**Penyebab:**
- App Password salah atau belum dibuat
- 2-Step Verification belum aktif
- Email atau password salah di .env

**Solusi:**
1. ✅ Pastikan 2-Step Verification sudah aktif
2. ✅ Buat ulang App Password
3. ✅ Copy paste App Password dengan benar
4. ✅ Pastikan MAIL_USERNAME adalah email Gmail lengkap
5. ✅ Jalankan `php artisan config:clear`

### Error: "Connection refused" atau "Connection timeout"
**Penyebab:**
- Firewall atau network blocking port 587
- Gmail SMTP diblokir oleh ISP

**Solusi:**
1. ✅ Cek koneksi internet
2. ✅ Cek firewall yang mungkin block port 587
3. ✅ Pastikan MAIL_HOST = smtp.gmail.com (bukan smtp.google.com)
4. ✅ Coba ganti port dari 587 ke 465:
   ```env
   MAIL_PORT=465
   MAIL_ENCRYPTION=ssl
   ```

### Email tidak sampai atau masuk Spam
**Penyebab:**
- Email dikirim dari Gmail dengan FROM address berbeda
- Domain tidak terverifikasi

**Solusi:**
1. ✅ Cek folder Spam di email penerima
2. ✅ Gunakan email Gmail yang sama di MAIL_FROM_ADDRESS
3. ✅ Cek storage/logs/laravel.log untuk error
4. ✅ Pastikan email penerima valid
5. ✅ Untuk production, gunakan dedicated email service

### Error: "Expected response code 250 but got 535"
**Penyebab:**
- Username atau password salah
- Menggunakan password Gmail biasa (bukan App Password)

**Solusi:**
1. ✅ **HARUS menggunakan App Password**, bukan password Gmail biasa
2. ✅ Pastikan 2-Step Verification aktif
3. ✅ Generate App Password baru
4. ✅ Update .env dengan App Password baru
5. ✅ Clear config: `php artisan config:clear`

### Email tidak terkirim, tidak ada error
**Penyebab:**
- Config cache belum di-clear
- Queue driver menggunakan database/redis

**Solusi:**
1. ✅ Clear semua cache:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan view:clear
   ```
2. ✅ Pastikan QUEUE_CONNECTION di .env:
   ```env
   QUEUE_CONNECTION=sync  # Gunakan 'sync' untuk testing
   ```

### Less Secure Apps (Metode Lama - DEPRECATED)
Gmail sudah tidak support "Less Secure Apps" sejak Mei 2022. 
**HARUS menggunakan App Password dengan 2-Step Verification.**

---

## 📧 Alternative: Mailtrap (Untuk Development)

Jika ingin testing tanpa kirim email sungguhan:

1. Daftar di https://mailtrap.io (gratis)
2. Buat inbox baru
3. Copy credentials
4. Update .env:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

Semua email akan tertangkap di Mailtrap inbox, tidak dikirim ke email sungguhan.

## 📚 Referensi

- Gmail SMTP Settings: https://support.google.com/mail/answer/7126229
- Laravel Mail Documentation: https://laravel.com/docs/11.x/mail
- App Password: https://support.google.com/accounts/answer/185833

---

**Need Help?**
Jika masih ada masalah, cek log di `storage/logs/laravel.log`
