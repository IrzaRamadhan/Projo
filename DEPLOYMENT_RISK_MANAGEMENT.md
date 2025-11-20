# 🚀 DEPLOYMENT GUIDE - Manajemen Risiko SPBE

## Langkah-Langkah Deployment

### 1️⃣ Jalankan Migrasi Database
```bash
php artisan migrate
```

### 2️⃣ Jalankan Seeder (Opsional - untuk data default)
```bash
php artisan db:seed --class=RiskManagementSeeder
```

**ATAU** akses melalui web interface setelah login sebagai `diskominfo`:
```
GET /diskominfo/risk-settings/initialize
```

### 3️⃣ Tambahkan Include Form Risiko ke View Asset

Edit file berikut:
- `resources/views/admin/asset-barang/create.blade.php`
- `resources/views/admin/asset-barang/edit.blade.php`

Tambahkan sebelum tombol submit:
```blade
{{-- Risk Assessment Form --}}
@include('assets.partials.risk_form')
```

### 4️⃣ Pastikan Alpine.js Ter-load

Cek di `resources/views/layouts/app.blade.php` atau layout utama:
```html
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

Jika belum ada, tambahkan di tag `<head>` atau sebelum `</body>`.

### 5️⃣ Tambahkan Relasi di Model Asset

Edit `app/Models/Asset.php`, tambahkan:
```php
public function risks()
{
    return $this->hasMany(AssetRisk::class);
}
```

### 6️⃣ Clear Cache
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### 7️⃣ Compile Assets (jika menggunakan Vite/Mix)
```bash
npm run build
# atau untuk development
npm run dev
```

---

## ✅ Verifikasi Deployment

### Test 1: Akses Konfigurasi Risiko
```
Login sebagai: diskominfo
URL: /diskominfo/risk-settings
Expected: Tampil halaman index dengan tabel kategori risiko, area dampak, dll.
```

### Test 2: Akses Matriks Risiko
```
Login sebagai: diskominfo
URL: /diskominfo/risk-settings/matrix
Expected: Tampil matriks 5x5 dengan input besaran risiko
```

### Test 3: Form Penilaian Risiko
```
Login sebagai: admin dinas / opd
URL: /asset-barang/create
Expected: Form penilaian risiko muncul dengan Alpine.js interaktif
Action: Pilih level kemungkinan & dampak
Expected: Besaran risiko otomatis ter-kalkulasi dan tampil
```

### Test 4: Simpan Risiko
```
Login sebagai: admin dinas / opd
Action: Lengkapi form aset + tambah 1 risiko, submit
Expected: Aset tersimpan beserta risiko di database
Verifikasi: Cek tabel asset_risks
```

---

## 🔧 Troubleshooting

### Issue: Route not found
```bash
php artisan route:list | grep risk
```
Pastikan route `diskominfo.risk-settings.*` muncul.

**Solusi:** Cek `routes/web.php` apakah sudah ada:
```php
require __DIR__.'/risk-management.php';
```

### Issue: Middleware error
Pastikan middleware `role` terdaftar di `app/Http/Kernel.php` atau `bootstrap/app.php` (Laravel 11+).

**Solusi untuk Laravel 11:**
Edit `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\CheckRole::class,
    ]);
})
```

### Issue: Alpine.js not working
Buka browser console, cek error JavaScript.

**Solusi:**
- Pastikan Alpine.js CDN sudah ter-load
- Atau install via npm:
```bash
npm install alpinejs
```

### Issue: Model not found
```bash
composer dump-autoload
```

---

## 📊 Database Schema Verification

Cek tabel berhasil dibuat:
```sql
SHOW TABLES LIKE 'risk_%';
SHOW TABLES LIKE 'asset_risks';
```

Expected:
- `risk_settings`
- `risk_matrix_configs`
- `asset_risks`

Cek struktur tabel:
```sql
DESCRIBE risk_settings;
DESCRIBE risk_matrix_configs;
DESCRIBE asset_risks;
```

---

## 🎯 Next Steps

1. ✅ Deploy ke production
2. ✅ Training user diskominfo untuk konfigurasi
3. ✅ Training user admin dinas untuk penilaian risiko
4. ✅ Monitor penggunaan dan feedback
5. ✅ Optimize performance jika diperlukan

---

## 📞 Support

Jika mengalami kendala, hubungi tim development dengan informasi:
- Error message lengkap
- Screenshot
- Steps to reproduce
- Environment (PHP version, Laravel version, database)

---

**Happy Deploying! 🚀**
