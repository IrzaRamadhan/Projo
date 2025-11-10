# Panduan Implementasi Siklus Hidup Aset

## ✅ Sudah Diimplementasikan

### 1. Model & Database
- ✅ `app/Models/Asset.php` - Updated dengan helper methods
- ✅ `app/Models/AssetLifecycleLog.php` - Sudah ada

### 2. Services
- ✅ `app/Services/MaintenanceService.php` - Updated dengan logic baru
- ✅ `app/Services/AssetDecommissionService.php` - Updated
- ✅ `app/Services/AssetDisposalService.php` - Updated
- ✅ `app/Services/AssetLifecycleService.php` - Sudah ada

### 3. Controllers
- ✅ `app/Http/Controllers/Api/Admin/AssetLifecycleController.php` - Updated

### 4. Routes
- ✅ `routes/asset/lifecycle.php` - Sudah ada

### 5. Views (Blade Components)
- ✅ `resources/views/admin/asset-barang/partials/lifecycle-buttons.blade.php` - Tombol lifecycle
- ✅ `resources/views/admin/asset-barang/modals/complete-maintenance.blade.php` - Form maintenance
- ✅ `resources/views/admin/asset-barang/modals/propose-decommission.blade.php` - Form decommission
- ✅ `resources/views/admin/asset-barang/modals/reject-decommission.blade.php` - Form reject decommission
- ✅ `resources/views/admin/asset-barang/modals/propose-disposal.blade.php` - Form disposal
- ✅ `resources/views/admin/asset-barang/modals/reject-disposal.blade.php` - Form reject disposal

### 6. Dokumentasi
- ✅ `SIKLUS_HIDUP_ASET.md` - Dokumentasi lengkap

---

## 📋 Yang Perlu Dilakukan Selanjutnya

### 1. Update View Detail Asset
**File:** `resources/views/admin/asset-barang/show.blade.php`

Tambahkan include lifecycle buttons setelah informasi detail:

```blade
@extends('partials.layouts.master')

@section('title', 'Detail Asset Barang | Arise Digital App')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <!-- ... existing header ... -->
        </div>
        
        <div class="card-body">
            <!-- ... existing asset information ... -->
        </div>
    </div>

    {{-- TAMBAHKAN INI --}}
    @include('admin.asset-barang.partials.lifecycle-buttons')
</div>
@endsection
```

### 2. Update View Detail Asset SDM (Jika Ada)
**File:** `resources/views/admin/asset-sdm/show.blade.php`

Sama seperti di atas, include lifecycle buttons.

### 3. Buat Migration (Jika Belum Ada)

Pastikan kolom-kolom berikut ada di table `assets`:

```php
// Migration file: database/migrations/xxxx_update_assets_table_for_lifecycle.php

Schema::table('assets', function (Blueprint $table) {
    // Status
    $table->string('status')->default('aktif')->index();
    $table->string('fase_siklus_hidup')->nullable()->index();
    
    // Maintenance
    $table->date('tanggal_pemeliharaan')->nullable();
    $table->datetime('tanggal_pemeliharaan_selesai')->nullable();
    $table->integer('periode_pemeliharaan')->nullable()->comment('Dalam bulan');
    $table->decimal('harga_pemeliharaan', 15, 2)->nullable();
    $table->text('keterangan_pemeliharaan')->nullable();
    $table->string('bukti_pemeliharaan')->nullable();
    $table->boolean('is_scheduled_maintenance')->default(false);
    $table->datetime('notifikasi_pemeliharaan_terkirim')->nullable();
    
    // Decommission
    $table->string('status_penghentian')->nullable()->index();
    $table->foreignId('pengusul_penghentian_id')->nullable()->constrained('users');
    $table->datetime('tanggal_usulan_penghentian')->nullable();
    $table->text('alasan_penghentian')->nullable();
    $table->foreignId('verifikator_penghentian_id')->nullable()->constrained('users');
    $table->datetime('tanggal_verifikasi_penghentian')->nullable();
    $table->text('catatan_verifikasi_penghentian')->nullable();
    
    // Disposal
    $table->string('status_pembuangan')->nullable()->index();
    $table->foreignId('pengusul_pembuangan_id')->nullable()->constrained('users');
    $table->datetime('tanggal_usulan_pembuangan')->nullable();
    $table->text('alasan_pembuangan')->nullable();
    $table->string('metode_pembuangan')->nullable();
    $table->foreignId('verifikator_pembuangan_id')->nullable()->constrained('users');
    $table->datetime('tanggal_verifikasi_pembuangan')->nullable();
    $table->text('catatan_verifikasi_pembuangan')->nullable();
    $table->datetime('tanggal_pembuangan')->nullable();
});
```

Jalankan migration:
```bash
php artisan migrate
```

### 4. Create Notification Classes (Jika Belum Ada)

Pastikan notification classes berikut sudah ada:

```bash
php artisan make:notification ScheduledMaintenanceNotification
```

**File:** `app/Notifications/ScheduledMaintenanceNotification.php`

```php
<?php

namespace App\Notifications;

use App\Models\Asset;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ScheduledMaintenanceNotification extends Notification
{
    use Queueable;

    protected $asset;

    public function __construct(Asset $asset)
    {
        $this->asset = $asset;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Jadwal Pemeliharaan Asset')
            ->line("Asset {$this->asset->nama_asset} memerlukan pemeliharaan terjadwal.")
            ->line("Tanggal: {$this->asset->tanggal_pemeliharaan->format('d M Y')}")
            ->action('Lihat Detail', url("/assets/{$this->asset->id}"))
            ->line('Silakan lakukan pemeliharaan sesuai jadwal.');
    }

    public function toArray($notifiable)
    {
        return [
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->nama_asset,
            'maintenance_date' => $this->asset->tanggal_pemeliharaan,
            'message' => "Asset {$this->asset->nama_asset} memerlukan pemeliharaan terjadwal."
        ];
    }
}
```

### 5. Create Scheduler Command

**File:** `app/Console/Commands/CheckScheduledMaintenance.php`

```bash
php artisan make:command CheckScheduledMaintenance
```

```php
<?php

namespace App\Console\Commands;

use App\Services\MaintenanceService;
use Illuminate\Console\Command;

class CheckScheduledMaintenance extends Command
{
    protected $signature = 'maintenance:check-scheduled';
    protected $description = 'Check assets needing scheduled maintenance';

    protected $maintenanceService;

    public function __construct(MaintenanceService $maintenanceService)
    {
        parent::__construct();
        $this->maintenanceService = $maintenanceService;
    }

    public function handle()
    {
        $this->info('Checking scheduled maintenance...');
        
        $assets = $this->maintenanceService->getAssetsNeedingMaintenance();
        
        if ($assets->count() === 0) {
            $this->info('No assets need maintenance today.');
            return;
        }
        
        $this->info("Found {$assets->count()} assets needing maintenance.");
        
        foreach ($assets as $asset) {
            $this->maintenanceService->sendMaintenanceNotification($asset);
            $this->line("- Notification sent for: {$asset->nama_asset}");
        }
        
        $this->info('Done!');
    }
}
```

**Update:** `app/Console/Kernel.php`

```php
protected function schedule(Schedule $schedule)
{
    // Check scheduled maintenance every day at 08:00
    $schedule->command('maintenance:check-scheduled')
             ->dailyAt('08:00')
             ->timezone('Asia/Jakarta');
}
```

### 6. Update AssetNotificationService (Jika Belum Ada)

Pastikan service ini punya method untuk kirim notifikasi:

```php
// app/Services/AssetNotificationService.php

public static function notifyDecommissionProposed($asset, $user, $reason)
{
    // Send notification to verifikators
}

public static function notifyDecommissionVerified($asset, $verifier, $approved, $note)
{
    // Send notification to proposer
}

public static function notifyDisposalProposed($asset, $user, $reason, $method)
{
    // Send notification to verifikators
}

public static function notifyDisposalVerified($asset, $verifier, $approved, $note)
{
    // Send notification to proposer
}
```

### 7. Update UserActivityService (Jika Belum Ada)

Pastikan service ini punya method untuk log activity:

```php
// app/Services/UserActivityService.php

public static function logProposeDecommission($asset, $user, $reason)
{
    // Log activity
}

public static function logVerifyDecommission($asset, $verifier, $approved, $note)
{
    // Log activity
}

public static function logProposeDisposal($asset, $user, $reason, $method)
{
    // Log activity
}

public static function logVerifyDisposal($asset, $verifier, $approved, $note)
{
    // Log activity
}
```

### 8. Clear Cache

Setelah semua implementasi selesai:

```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

### 9. Testing

Jalankan testing manual:

1. **Login sebagai OPD Dinas**
   - Buat asset baru (status: pending)
   
2. **Login sebagai Verifikator**
   - Approve asset (status jadi: aktif)
   
3. **Login sebagai OPD Dinas**
   - Klik tombol "Maintenance" di detail asset
   - Status berubah jadi "pemeliharaan"
   - Klik "Selesai Pemeliharaan"
   - Isi form lengkap
   - Submit → status kembali "aktif"
   
4. **Test Decommission**
   - Klik "Decommission"
   - Isi alasan
   - Login sebagai Verifikator
   - Approve → status jadi "non-aktif"
   
5. **Test Disposal**
   - Dari asset non-aktif
   - Klik "Disposal"
   - Isi alasan & metode
   - Login sebagai Verifikator
   - Approve → status jadi "dihapus"

---

## 🔧 Troubleshooting

### Error: "Class 'Storage' not found"
Tambahkan di bagian atas file:
```php
use Illuminate\Support\Facades\Storage;
```

### Error: "Call to undefined method"
Clear cache:
```bash
php artisan cache:clear
composer dump-autoload
```

### Error: "Column not found"
Pastikan migration sudah dijalankan:
```bash
php artisan migrate:status
php artisan migrate
```

### JavaScript tidak berjalan
Pastikan jQuery dan SweetAlert2 sudah diload di layout:
```blade
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
```

---

## 📞 Support

Jika ada pertanyaan atau masalah, silakan hubungi tim development atau baca dokumentasi lengkap di `SIKLUS_HIDUP_ASET.md`.

---

**Status:** ✅ Ready to implement
**Last Updated:** 10 November 2025
