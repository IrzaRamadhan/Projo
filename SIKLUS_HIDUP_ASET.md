# Dokumentasi Siklus Hidup Aset - Sprint 2

## Overview
Dokumentasi ini menjelaskan implementasi lengkap untuk Siklus Hidup Aset (Asset Lifecycle) dengan fitur Maintenance, Decommission, dan Disposal.

## Status Asset

### 1. Status Utama
- **aktif** - Asset sedang beroperasi normal
- **pemeliharaan** - Asset sedang dalam proses maintenance
- **pending** - Asset baru, menunggu verifikasi
- **non-aktif** - Asset sudah di-decommission (tidak beroperasi)
- **dihapus** - Asset sudah di-disposal (dihapus dari sistem)
- **ditolak** - Asset verifikasi ditolak

### 2. Status Tambahan
- **status_penghentian** (Decommission):
  - `null` - Belum ada pengajuan
  - `diusulkan` - Menunggu verifikasi
  - `ditolak` - Pengajuan ditolak, asset kembali aktif
  - `disetujui` - Pengajuan disetujui, asset jadi non-aktif

- **status_pembuangan** (Disposal):
  - `null` - Belum ada pengajuan
  - `diusulkan` - Menunggu verifikasi
  - `ditolak` - Pengajuan ditolak, asset tetap non-aktif
  - `disetujui` - Pengajuan disetujui, asset jadi dihapus

## Alur Siklus Hidup Asset

```
[PENDING] 
    ↓ (verifikator approve)
[AKTIF] ←→ [PEMELIHARAAN]
    ↓ (decommission diajukan → verifikator)
[AKTIF/DITOLAK] atau [NON-AKTIF/DISETUJUI]
    ↓ (jika non-aktif, disposal diajukan → verifikator)
[NON-AKTIF/DITOLAK] atau [DIHAPUS/DISETUJUI]
```

## 1. Pemeliharaan / Maintenance

### A. Hak Akses
- **Yang dapat melakukan**: OPD Dinas **saja**
- **Verifikator TIDAK bisa** melakukan maintenance

### B. Jenis Maintenance

#### 1) Pemeliharaan Insidental
Dilakukan sewaktu-waktu saat diperlukan:

**Langkah-langkah:**
1. **OPD klik tombol "Maintenance"** di detail asset (status aktif)
2. Status asset berubah menjadi **"pemeliharaan"**
3. OPD mengisi **form pemeliharaan lengkap**:
   - Semua data asset bisa diupdate (nama, kode BMD, lokasi, dll)
   - **Keterangan pemeliharaan** (wajib)
   - **Harga pemeliharaan** (optional)
   - **Bukti pemeliharaan** (upload file, optional)
   - **Periode pemeliharaan** (optional, untuk schedule selanjutnya)
4. Jika belum klik **Submit**, status tetap "pemeliharaan"
5. Setelah klik **Submit**:
   - Status kembali ke **"aktif"**
   - `tanggal_pemeliharaan_selesai` = sekarang
   - Jika ada `periode_pemeliharaan`, hitung `tanggal_pemeliharaan` berikutnya

#### 2) Pemeliharaan Terjadwal
Sistem akan mengirim notifikasi otomatis saat waktunya maintenance:

**Cara kerja:**
1. Asset memiliki `periode_pemeliharaan` (dalam bulan, misal: 6)
2. Sistem cek setiap hari (via scheduler) apakah ada asset yang `tanggal_pemeliharaan <= hari ini`
3. Jika ya, kirim **notifikasi** ke:
   - OPD dinas terkait
   - Admin dinas terkait
   - Diskominfo
4. **Status TIDAK berubah** sebelum OPD melakukan maintenance
5. OPD melakukan maintenance seperti insidental di atas

### C. Parent-Child Behavior
- **Ketika parent sedang maintenance**, semua **children juga otomatis jadi maintenance**
- Status children berubah menjadi "pemeliharaan"
- Log dicatat bahwa triggered by parent
- Recursive: jika child punya children, semua ikut maintenance

### D. Perubahan Tanggal Pemeliharaan
- Saat maintenance insidental selesai (submit form):
  - `tanggal_pemeliharaan` berubah berdasarkan pemeliharaan terakhir
  - `tanggal_pemeliharaan_selanjutnya` = `tanggal_pemeliharaan_selesai` + `periode_pemeliharaan` bulan
- Contoh:
  - Periode = 6 bulan
  - Maintenance selesai 10 Nov 2025
  - Pemeliharaan selanjutnya = 10 Mei 2026

### E. API Endpoints

#### Start Maintenance (Insidental)
```http
POST /api/assets/{asset}/lifecycle/maintenance/start
Authorization: Bearer {token}
```

**Response:**
```json
{
  "status": "success",
  "message": "Asset berhasil dipindahkan ke status pemeliharaan. Silakan lengkapi form pemeliharaan.",
  "data": {
    "id": 1,
    "status": "pemeliharaan",
    ...
  }
}
```

#### Complete Maintenance (Submit Form)
```http
POST /api/assets/{asset}/lifecycle/maintenance/complete
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "keterangan_pemeliharaan": "Penggantian komponen AC",
  "harga_pemeliharaan": 500000,
  "bukti_pemeliharaan": (file),
  "nama_asset": "AC Ruang Meeting", // bisa diupdate
  "lokasi_id": 5, // bisa diupdate
  "periode_pemeliharaan": 6 // bisa diupdate
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Pemeliharaan selesai. Asset kembali ke status aktif.",
  "data": {
    "id": 1,
    "status": "aktif",
    "tanggal_pemeliharaan_selesai": "2025-11-10T10:30:00",
    "tanggal_pemeliharaan": "2026-05-10T00:00:00",
    ...
  }
}
```

---

## 2. Decommission (Penghentian Asset)

### A. Hak Akses
- **Pengajuan**: OPD Dinas, Admin Dinas, Diskominfo
- **Verifikasi**: Verifikator, Admin Dinas, Diskominfo

### B. Persyaratan
- Asset harus berstatus **"aktif"**
- Belum ada pengajuan decommission sebelumnya (`status_penghentian = null`)

### C. Alur Proses

#### 1) Pengajuan Decommission
```http
POST /api/assets/{asset}/lifecycle/decommission/propose
Authorization: Bearer {token}

{
  "reason": "Asset sudah terlalu tua dan tidak efisien"
}
```

**Yang terjadi:**
- `status_penghentian` = `"diusulkan"`
- Status asset tetap **"aktif"**
- `pengusul_penghentian_id` = user yang mengajukan
- Notifikasi dikirim ke Verifikator

#### 2) Verifikasi Decommission
```http
POST /api/assets/{asset}/lifecycle/decommission/verify
Authorization: Bearer {token}

{
  "approved": true, // atau false
  "notes": "Disetujui karena sudah melewati masa pakai"
}
```

**Jika DISETUJUI (`approved: true`):**
- `status` berubah menjadi **"non-aktif"**
- `status_penghentian` = `"disetujui"`
- `fase_siklus_hidup` = `"penghentian"`
- Asset tidak bisa dioperasikan lagi
- Bisa dilanjutkan ke **Disposal**

**Jika DITOLAK (`approved: false`):**
- `status` kembali ke **"aktif"**
- `status_penghentian` = `"ditolak"`
- `fase_siklus_hidup` = `"operasional"`
- Data pengajuan direset (pengusul, alasan, dll)
- Asset bisa dioperasikan kembali normal

### D. Keterbatasan
- Asset yang sedang **pemeliharaan** TIDAK bisa diajukan decommission
- Harus status **aktif** dulu

---

## 3. Disposal (Pembuangan Asset)

### A. Hak Akses
- **Pengajuan**: OPD Dinas, Admin Dinas, Diskominfo
- **Verifikasi**: Verifikator, Admin Dinas, Diskominfo

### B. Persyaratan
- Asset harus berstatus **"non-aktif"**
- Decommission harus sudah **disetujui** (`status_penghentian = "disetujui"`)
- Belum ada pengajuan disposal sebelumnya (`status_pembuangan = null`)

### C. Alur Proses

#### 1) Pengajuan Disposal
```http
POST /api/assets/{asset}/lifecycle/disposal/propose
Authorization: Bearer {token}

{
  "reason": "Asset tidak dapat diperbaiki lagi",
  "method": "dimusnahkan" // dijual | dihibahkan | dimusnahkan | lainnya
}
```

**Yang terjadi:**
- `status_pembuangan` = `"diusulkan"`
- Status asset tetap **"non-aktif"**
- `pengusul_pembuangan_id` = user yang mengajukan
- Notifikasi dikirim ke Verifikator

#### 2) Verifikasi Disposal
```http
POST /api/assets/{asset}/lifecycle/disposal/verify
Authorization: Bearer {token}

{
  "approved": true, // atau false
  "notes": "Disetujui untuk dimusnahkan"
}
```

**Jika DISETUJUI (`approved: true`):**
- `status` berubah menjadi **"dihapus"**
- `status_pembuangan` = `"disetujui"`
- `fase_siklus_hidup` = `"dibuang"`
- `tanggal_pembuangan` = sekarang
- Asset sudah tidak ada dalam sistem operasional

**Jika DITOLAK (`approved: false`):**
- `status` tetap **"non-aktif"**
- `status_pembuangan` = `"ditolak"`
- Data pengajuan disposal direset (pengusul, alasan, metode, dll)
- Asset tetap decommissioned tapi tidak dihapus
- Bisa diajukan disposal lagi di kemudian hari

---

## 4. Tombol di Detail Asset

### Tampilan Tombol (Tergantung Status & Role)

#### Status: **AKTIF**
**Role: OPD Dinas**
- [🔧 Maintenance] - Pindah ke status pemeliharaan
- [⛔ Decommission] - Ajukan penghentian

**Role: Verifikator**
- (Hanya lihat saja, tidak ada aksi)

#### Status: **PEMELIHARAAN**
**Role: OPD Dinas**
- [✅ Selesai Pemeliharaan] - Buka form untuk complete maintenance

**Role: Verifikator**
- (Hanya lihat saja)

#### Status: **NON-AKTIF** (Decommission disetujui)
**Role: OPD Dinas**
- [🗑️ Disposal] - Ajukan pembuangan

**Role: Verifikator**
- (Hanya lihat saja)

#### Status: **Pengajuan Pending**
**Role: Verifikator**
- [✓ Setujui] / [✗ Tolak] - Untuk decommission/disposal yang diusulkan

### Implementasi Tombol (Contoh)
```blade
@if($asset->status === 'aktif')
    @can('opd-dinas')
        <button class="btn btn-warning" onclick="startMaintenance({{ $asset->id }})">
            <i class="ri-tools-line"></i> Maintenance
        </button>
        <button class="btn btn-danger" onclick="proposeDecommission({{ $asset->id }})">
            <i class="ri-shut-down-line"></i> Decommission
        </button>
    @endcan
@endif

@if($asset->status === 'pemeliharaan')
    @can('opd-dinas')
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCompleteMaintenance">
            <i class="ri-check-line"></i> Selesai Pemeliharaan
        </button>
    @endcan
@endif

@if($asset->status === 'non-aktif' && $asset->status_penghentian === 'disetujui')
    @can('opd-dinas')
        <button class="btn btn-dark" onclick="proposeDisposal({{ $asset->id }})">
            <i class="ri-delete-bin-line"></i> Disposal
        </button>
    @endcan
@endif

@if($asset->status_penghentian === 'diusulkan' || $asset->status_pembuangan === 'diusulkan')
    @can('verifikator')
        <button class="btn btn-success" onclick="approve({{ $asset->id }})">
            <i class="ri-check-line"></i> Setujui
        </button>
        <button class="btn btn-danger" onclick="reject({{ $asset->id }})">
            <i class="ri-close-line"></i> Tolak
        </button>
    @endcan
@endif
```

---

## 5. Services yang Diupdate

### MaintenanceService
**File:** `app/Services/MaintenanceService.php`

**Methods:**
- `startMaintenance()` - Ubah status ke pemeliharaan (termasuk children)
- `completeMaintenance()` - Submit form, kembali ke aktif, hitung next schedule
- `setChildrenToMaintenance()` - Recursive untuk semua anak
- `setChildrenToActive()` - Recursive untuk semua anak
- `handleFileUpload()` - Upload bukti pemeliharaan
- `getAssetsNeedingMaintenance()` - Cari asset yang perlu maintenance terjadwal
- `sendMaintenanceNotification()` - Kirim notif ke OPD, Admin, Diskominfo

### AssetDecommissionService
**File:** `app/Services/AssetDecommissionService.php`

**Methods:**
- `proposeDecommission()` - Ajukan penghentian (status tetap aktif)
- `verifyDecommission()` - Verifikasi (setuju → non-aktif, tolak → aktif)

### AssetDisposalService
**File:** `app/Services/AssetDisposalService.php`

**Methods:**
- `proposeDisposal()` - Ajukan pembuangan (dari non-aktif)
- `verifyDisposal()` - Verifikasi (setuju → dihapus, tolak → tetap non-aktif)

---

## 6. Model Updates

### Asset Model
**File:** `app/Models/Asset.php`

**Fillable Fields Tambahan:**
```php
'status', // aktif, pemeliharaan, pending, non-aktif, dihapus, ditolak
'status_penghentian', // null, diusulkan, ditolak, disetujui
'status_pembuangan', // null, diusulkan, ditolak, disetujui
```

**Helper Methods:**
- `canMoveToMaintenance()` - Cek apakah bisa maintenance (status = aktif)
- `canProposeDecommission()` - Cek apakah bisa decommission (status = aktif)
- `canProposeDisposal()` - Cek apakah bisa disposal (status = non-aktif && decommission disetujui)
- `isInMaintenance()` - Status = pemeliharaan
- `isDecommissioned()` - Status = non-aktif
- `isDisposed()` - Status = dihapus
- `hasChildren()` - Punya child assets
- `isMaintenanceDue()` - Waktunya maintenance terjadwal
- `calculateNextMaintenanceDate()` - Hitung tanggal maintenance berikutnya

---

## 7. Routes

**File:** `routes/asset/lifecycle.php`

```php
// Maintenance (OPD only)
Route::post('/{asset}/lifecycle/maintenance/start', [AssetLifecycleController::class, 'startMaintenance']);
Route::post('/{asset}/lifecycle/maintenance/complete', [AssetLifecycleController::class, 'completeMaintenance']);

// Decommission
Route::post('/{asset}/lifecycle/decommission/propose', [AssetLifecycleController::class, 'proposeDecommission']);
Route::post('/{asset}/lifecycle/decommission/verify', [AssetLifecycleController::class, 'verifyDecommission']);

// Disposal
Route::post('/{asset}/lifecycle/disposal/propose', [AssetLifecycleController::class, 'proposeDisposal']);
Route::post('/{asset}/lifecycle/disposal/verify', [AssetLifecycleController::class, 'verifyDisposal']);

// History
Route::get('/{asset}/lifecycle/history', [AssetLifecycleController::class, 'getLifecycleHistory']);
```

---

## 8. Database Fields Reference

### Table: `assets`

| Field | Type | Description |
|-------|------|-------------|
| `status` | varchar | aktif, pemeliharaan, pending, non-aktif, dihapus, ditolak |
| `fase_siklus_hidup` | varchar | operasional, pemeliharaan, penghentian, dibuang |
| `tanggal_pemeliharaan` | date | Tanggal pemeliharaan terjadwal berikutnya |
| `tanggal_pemeliharaan_selesai` | datetime | Tanggal selesai maintenance terakhir |
| `periode_pemeliharaan` | int | Periode dalam bulan (misal: 6) |
| `harga_pemeliharaan` | decimal | Biaya pemeliharaan terakhir |
| `keterangan_pemeliharaan` | text | Catatan pemeliharaan |
| `bukti_pemeliharaan` | varchar | Path file bukti |
| `is_scheduled_maintenance` | boolean | Apakah maintenance terjadwal? |
| `notifikasi_pemeliharaan_terkirim` | datetime | Kapan notifikasi terkirim |
| `status_penghentian` | varchar | null, diusulkan, ditolak, disetujui |
| `pengusul_penghentian_id` | bigint | User ID yang mengusulkan |
| `tanggal_usulan_penghentian` | datetime | Waktu pengajuan |
| `alasan_penghentian` | text | Alasan decommission |
| `verifikator_penghentian_id` | bigint | User ID verifikator |
| `tanggal_verifikasi_penghentian` | datetime | Waktu verifikasi |
| `catatan_verifikasi_penghentian` | text | Catatan verifikator |
| `status_pembuangan` | varchar | null, diusulkan, ditolak, disetujui |
| `pengusul_pembuangan_id` | bigint | User ID yang mengusulkan |
| `tanggal_usulan_pembuangan` | datetime | Waktu pengajuan |
| `alasan_pembuangan` | text | Alasan disposal |
| `metode_pembuangan` | varchar | dijual, dihibahkan, dimusnahkan, lainnya |
| `verifikator_pembuangan_id` | bigint | User ID verifikator |
| `tanggal_verifikasi_pembuangan` | datetime | Waktu verifikasi |
| `catatan_verifikasi_pembuangan` | text | Catatan verifikator |
| `tanggal_pembuangan` | datetime | Waktu asset dihapus |

---

## 9. Testing Checklist

### Maintenance
- [ ] OPD bisa start maintenance dari asset aktif
- [ ] Status berubah menjadi "pemeliharaan"
- [ ] Form maintenance bisa update semua field asset
- [ ] File bukti pemeliharaan bisa diupload
- [ ] Setelah submit, status kembali "aktif"
- [ ] Tanggal pemeliharaan selanjutnya dihitung dengan benar
- [ ] Parent maintenance → semua children ikut maintenance
- [ ] Parent selesai maintenance → semua children kembali aktif
- [ ] Notifikasi terjadwal terkirim saat tanggal pemeliharaan tiba
- [ ] Verifikator TIDAK bisa melakukan maintenance

### Decommission
- [ ] Bisa diajukan dari asset aktif
- [ ] Status tetap aktif saat diusulkan
- [ ] Verifikator bisa approve/reject
- [ ] Approve → asset jadi non-aktif
- [ ] Reject → asset kembali aktif
- [ ] TIDAK bisa diajukan dari asset pemeliharaan

### Disposal
- [ ] Hanya bisa dari asset non-aktif
- [ ] Harus decommission sudah disetujui
- [ ] Status tetap non-aktif saat diusulkan
- [ ] Approve → asset jadi dihapus
- [ ] Reject → asset tetap non-aktif
- [ ] Metode disposal tercatat (dijual/dihibah/dimusnahkan)

---

## 10. Summary

### Status Flow
```
PENDING → (approve) → AKTIF
AKTIF ↔ PEMELIHARAAN
AKTIF → (decommission diusulkan) → AKTIF/DITOLAK atau NON-AKTIF/DISETUJUI
NON-AKTIF → (disposal diusulkan) → NON-AKTIF/DITOLAK atau DIHAPUS/DISETUJUI
```

### Key Points
1. ✅ **Maintenance hanya bisa dilakukan OPD Dinas** (bukan verifikator)
2. ✅ **Parent maintenance → children ikut maintenance** (recursive)
3. ✅ **Form maintenance bisa update semua data asset**
4. ✅ **Status tidak berubah sebelum OPD melakukan maintenance** (meski notif sudah terkirim)
5. ✅ **Decommission: aktif → diusulkan → ditolak(aktif) / disetujui(non-aktif)**
6. ✅ **Disposal: non-aktif → diusulkan → ditolak(non-aktif) / disetujui(dihapus)**
7. ✅ **Tanggal pemeliharaan berubah berdasarkan pemeliharaan terakhir**

---

**Implementasi sudah sesuai dengan requirement!** 🎉
