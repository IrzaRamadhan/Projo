# Catatan Database - Arise Digital App

## ⚠️ PENTING: Database yang Benar

### Database Aplikasi Ini
- **Nama Database**: `arise-digital-app`
- **Table Users**: `users` (BUKAN `pengguna`)
- **Model**: `App\Models\User`

### Jangan Bingung dengan Database Lain!

Jika Anda menggunakan TablePlus atau database viewer lainnya, pastikan Anda sedang melihat database **`arise-digital-app`**, BUKAN:
- ❌ `siprima_db` (ada table `pengguna`)
- ❌ Database lain yang ada di server MySQL yang sama

## Struktur Table Users

```sql
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL UNIQUE,
  `email` varchar(255) NOT NULL UNIQUE,
  `email_verified_at` timestamp NULL,
  `password` varchar(255) NOT NULL,
  `dinas_id` bigint unsigned NULL,
  `role_id` bigint unsigned NOT NULL,
  `status` enum('Active','Inactive','Suspended') DEFAULT 'Active',
  `google_id` varchar(255) NULL,
  `avatar` varchar(255) NULL,
  `otp_code` varchar(6) NULL,
  `otp_expires_at` timestamp NULL,
  `otp_last_sent_at` timestamp NULL,
  `otp_attempts` int DEFAULT 0,
  `status_verifikasi` enum('pending','disetujui','ditolak') NULL,
  `aksi_type` enum('create','update') NULL,
  `verifikator_id` bigint unsigned NULL,
  `tanggal_verifikasi` timestamp NULL,
  `catatan_verifikasi` text NULL,
  `created_by` bigint unsigned NULL,
  `updated_by` bigint unsigned NULL,
  `remember_token` varchar(100) NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`dinas_id`) REFERENCES `dinas` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`verifikator_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
);
```

## Model User - Relasi

### Relasi yang Sudah Diimplementasikan:

```php
// Di Model User
public function role() // User punya 1 role
public function dinas() // User dari 1 dinas
public function verifikator() // User diverifikasi oleh user lain
public function creator() // User dibuat oleh user lain
public function updater() // User diupdate oleh user lain

// Di Model Asset
public function verifikator() // Asset diverifikasi oleh User
public function pengusulPenghentian() // Decommission diusulkan oleh User
public function verifikatorPenghentian() // Decommission diverifikasi oleh User
public function pengusulPembuangan() // Disposal diusulkan oleh User
public function verifikatorPembuangan() // Disposal diverifikasi oleh User
public function creator() // Asset dibuat oleh User
public function updater() // Asset diupdate oleh User
```

## Cara Memastikan Database yang Benar di TablePlus

1. Klik pada nama connection di sidebar kiri
2. Lihat bagian atas window - harus tertulis `arise-digital-app`
3. Jika masih melihat `pengguna` atau `siprima_db`, Anda sedang membuka database yang salah
4. Switch ke database `arise-digital-app`

## Query untuk Cek Database Aktif

```sql
-- Cek database yang sedang aktif
SELECT DATABASE();

-- List semua table di database arise-digital-app
SHOW TABLES FROM `arise-digital-app`;

-- Cek jumlah users
SELECT COUNT(*) FROM `arise-digital-app`.`users`;
```

## Seeder untuk Users

File: `database/seeders/DatabaseSeeder.php`

Gunakan seeder untuk membuat user test:

```bash
php artisan db:seed
```

Atau buat manual:

```bash
php artisan tinker
>>> App\Models\User::factory()->create(['email' => 'admin@test.com']);
```

---

**Kesimpulan**: 
- ✅ Aplikasi ini SUDAH MENGGUNAKAN table `users` dengan benar
- ✅ Model `User` sudah benar
- ✅ TIDAK ADA table `pengguna` di database `arise-digital-app`
- ⚠️ Yang Anda lihat di screenshot adalah database LAIN (`siprima_db`)
