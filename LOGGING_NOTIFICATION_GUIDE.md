# Sistem Logging dan Notifikasi Aset

## 📋 Overview

Sistem ini mengimplementasikan logging aktivitas user dan notifikasi untuk workflow penghentian (decommission) dan pembuangan (disposal) aset.

## 🔄 Workflow

### 1. **Login Activity**
```php
// Di AuthController atau LoginController
use App\Services\UserActivityService;

public function login(Request $request)
{
    // ... proses login
    
    if ($user) {
        UserActivityService::logLogin($user);
        // action_type: create
        // target_type: login
    }
}

public function logout(Request $request)
{
    $user = Auth::user();
    UserActivityService::logLogout($user);
    // action_type: delete
    // target_type: login
    
    // ... proses logout
}
```

### 2. **Asset CRUD Operations**
```php
use App\Services\UserActivityService;

// Create Asset
public function store(Request $request)
{
    $asset = Asset::create($validatedData);
    UserActivityService::logCreateAsset($asset, Auth::user());
    // action_type: create
    // target_type: asset
}

// Update Asset
public function update(Request $request, Asset $asset)
{
    $changes = $asset->getDirty(); // Ambil perubahan
    $asset->update($validatedData);
    UserActivityService::logUpdateAsset($asset, Auth::user(), $changes);
    // action_type: update
    // target_type: asset
}

// Delete Asset
public function destroy(Asset $asset)
{
    UserActivityService::logDeleteAsset($asset, Auth::user());
    $asset->delete();
    // action_type: delete
    // target_type: asset
}
```

### 3. **Penghentian Aset (Decommission)**

#### A. Pengajuan oleh OPD
```php
use App\Services\AssetDecommissionService;

public function proposeDecommission(Request $request, Asset $asset)
{
    $validated = $request->validate([
        'reason' => 'required|string',
    ]);
    
    $result = AssetDecommissionService::proposeDecommission(
        $asset, 
        $validated['reason']
    );
    
    // Jika OPD: 
    // - Log dibuat dengan action_type: create, target_type: penghentian_asset
    // - Status: diusulkan
    // - Notifikasi dikirim ke Verifikator & Admin
    
    // Jika Diskominfo:
    // - Log dibuat dengan action_type: create, target_type: penghentian_asset
    // - Status: otomatis_diverifikasi
    // - TIDAK ada notifikasi (langsung terverifikasi)
    
    return response()->json($result);
}
```

**Notifikasi yang dikirim:**
- **Kepada**: Semua Verifikator + Admin + Diskominfo
- **Isi**: "{User} mengajukan penghentian aset: {Nama Aset}"
- **Channel**: Database + Email
- **Action Required**: Ya

#### B. Verifikasi oleh Verifikator/Admin
```php
use App\Services\AssetDecommissionService;

public function verifyDecommission(Request $request, Asset $asset)
{
    $validated = $request->validate([
        'approved' => 'required|boolean',
        'note' => 'nullable|string',
    ]);
    
    $result = AssetDecommissionService::verifyDecommission(
        $asset,
        $validated['approved'],
        $validated['note'] ?? null
    );
    
    // Log dibuat dengan:
    // - action_type: verify (jika approved) atau reject (jika ditolak)
    // - target_type: penghentian_asset
    
    // Notifikasi dikirim ke pengusul (OPD)
    
    return response()->json($result);
}
```

**Notifikasi yang dikirim:**
- **Kepada**: User yang mengajukan (OPD)
- **Isi**: "Pengajuan penghentian aset {Nama Aset} telah {disetujui/ditolak} oleh {Verifikator}"
- **Channel**: Database + Email
- **Action Required**: Tidak

### 4. **Pembuangan Aset (Disposal)**

#### A. Pengajuan oleh OPD
```php
use App\Services\AssetDisposalService;

public function proposeDisposal(Request $request, Asset $asset)
{
    $validated = $request->validate([
        'reason' => 'required|string',
        'method' => 'required|in:dijual,dihibahkan,dimusnahkan,lainnya',
    ]);
    
    $result = AssetDisposalService::proposeDisposal(
        $asset, 
        $validated['reason'],
        $validated['method']
    );
    
    // Jika OPD:
    // - Log: action_type: create, target_type: pembuangan_asset
    // - Status: diusulkan
    // - Notifikasi ke Verifikator & Admin
    
    // Jika Diskominfo:
    // - Log: action_type: create, target_type: pembuangan_asset  
    // - Status: otomatis_diverifikasi
    // - TIDAK ada notifikasi
    
    return response()->json($result);
}
```

**Notifikasi yang dikirim:**
- **Kepada**: Semua Verifikator + Admin + Diskominfo
- **Isi**: "{User} mengajukan pembuangan aset: {Nama Aset}"
- **Channel**: Database + Email
- **Action Required**: Ya

#### B. Verifikasi oleh Verifikator/Admin
```php
use App\Services\AssetDisposalService;

public function verifyDisposal(Request $request, Asset $asset)
{
    $validated = $request->validate([
        'approved' => 'required|boolean',
        'note' => 'nullable|string',
    ]);
    
    $result = AssetDisposalService::verifyDisposal(
        $asset,
        $validated['approved'],
        $validated['note'] ?? null
    );
    
    // Log dibuat dengan:
    // - action_type: verify atau reject
    // - target_type: pembuangan_asset
    
    // Notifikasi dikirim ke pengusul
    
    return response()->json($result);
}
```

**Notifikasi yang dikirim:**
- **Kepada**: User yang mengajukan (OPD)
- **Isi**: "Pengajuan pembuangan aset {Nama Aset} telah {disetujui/ditolak} oleh {Verifikator}"
- **Channel**: Database + Email
- **Action Required**: Tidak

## 📊 Struktur Data

### UserLog
```php
[
    'user_id' => 1,
    'action_type' => 'create', // create, update, delete, verify, reject
    'target_type' => 'penghentian_asset', // login, asset, penghentian_asset, pembuangan_asset
    'target_id' => 123,
    'description' => 'John Doe mengajukan penghentian aset: Laptop',
    'meta' => [
        'asset_id' => 123,
        'asset_name' => 'Laptop',
        'reason' => 'Rusak berat',
        'status' => 'diusulkan',
    ],
    'requires_verification' => true,
    'status' => 'pending', // pending, approved, rejected
]
```

### Notification
```php
[
    'type' => 'penghentian_asset_diajukan',
    'title' => 'Pengajuan Penghentian Aset',
    'message' => 'John Doe mengajukan penghentian aset: Laptop',
    'asset_id' => 123,
    'asset_name' => 'Laptop',
    'proposer_name' => 'John Doe',
    'requires_action' => true,
]
```

## 🎯 Target Type Reference

| Action | action_type | target_type |
|--------|-------------|-------------|
| Login | create | login |
| Logout | delete | login |
| Buat Asset | create | asset |
| Update Asset | update | asset |
| Hapus Asset | delete | asset |
| Ajukan Penghentian | create | penghentian_asset |
| Verifikasi Penghentian (Setuju) | verify | penghentian_asset |
| Verifikasi Penghentian (Tolak) | reject | penghentian_asset |
| Ajukan Pembuangan | create | pembuangan_asset |
| Verifikasi Pembuangan (Setuju) | verify | pembuangan_asset |
| Verifikasi Pembuangan (Tolak) | reject | pembuangan_asset |

## 🔔 Notification Classes

1. **PenghentianAssetDiajukanNotification** - Dikirim ke Verifikator/Admin ketika ada pengajuan penghentian
2. **PenghentianAssetDiverifikasiNotification** - Dikirim ke pengusul setelah verifikasi
3. **PembuanganAssetDiajukanNotification** - Dikirim ke Verifikator/Admin ketika ada pengajuan pembuangan  
4. **PembuanganAssetDiverifikasiNotification** - Dikirim ke pengusul setelah verifikasi

## 📧 Email Templates

Email akan dikirim otomatis menggunakan queue. Pastikan konfigurasi mail sudah benar di `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

Jalankan queue worker:
```bash
php artisan queue:work
```

## 📱 Mengambil Notifikasi di Frontend

```php
// Get unread notifications
$notifications = Auth::user()->unreadNotifications;

// Mark as read
Auth::user()->unreadNotifications->markAsRead();

// Get specific notification
$notification = Auth::user()->notifications()->find($id);
```

## ✅ Checklist Implementasi

- [x] UserActivityService - Service untuk logging
- [x] AssetNotificationService - Service untuk notifikasi
- [x] AssetDecommissionService - Service untuk penghentian
- [x] AssetDisposalService - Service untuk pembuangan
- [x] Notification classes (4 classes)
- [x] Email templates (built-in)
- [ ] Implementasi di Controller
- [ ] Frontend untuk menampilkan notifikasi
- [ ] Testing

## 🚀 Next Steps

1. Implementasikan service di Controller
2. Buat API endpoint untuk notifikasi
3. Buat UI untuk notifikasi di frontend
4. Setup queue worker untuk email
5. Testing workflow lengkap
