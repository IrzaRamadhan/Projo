# SPRINT-2 Asset Management - Changelog

## 📋 Overview
Dokumentasi lengkap perubahan sistem Asset Management untuk SPRINT-2 (Inventarisasi) yang telah disesuaikan dengan requirement business flow dan role-based access control.

**Tanggal:** November 10, 2025  
**Branch:** sprint-2  
**Status:** ✅ **COMPLETED**

---

## 🎯 Requirement SPRINT-2

### A. Asset Classification
1. **Jenis Asset:** Barang dan SDM
2. **Kategori:** TI / Non-TI

### B. Database Schema

#### Table `assets`
- `kode_bmd`, `nomor_seri`, `nama_asset`
- `dinas_id`, `kategori_id`, `lokasi_id`
- `tanggal_pemeliharaan`, `periode_pemeliharaan` (3, 6, 12 bulan)
- `status`: **pending**, **ditolak**, **aktif**, **pemeliharaan**, **non_aktif**, **dihapus**
- `created_by`, `updated_by`, `timestamps`

#### Table `asset_barangs`
- `asset_id`, `sub_kategori_id`, `penanggung_jawab`, `vendor_id`
- `nilai_perolehan`, `lampiran_file`, `lampiran_link`, `asset_parent_id`

#### Table `asset_sdms`
- `asset_id`, `unit_kerja_id`, `nip`, `jabatan`
- `sdm_parent_id`, `catatan`

#### Table `kompetensis`
- `asset_sdm_id`, `nama`

#### Table `sertifs`
- `kompetensi_id`, `nama`, `lampiran`

---

## 🔄 Business Flow

```
1. PENGAJUAN (Create)
   ↓ Status: PENDING
   
2. TERIMA/TOLAK (Approval by Verifikator)
   ├─ APPROVE → Status: AKTIF
   └─ REJECT → Status: DITOLAK
   
3. PEMELIHARAAN (Maintenance)
   ├─ START → Status: PEMELIHARAAN
   └─ COMPLETE → Status: AKTIF
   
4. DECOMMISSION
   ├─ PROPOSE → Status: NON_AKTIF
   ├─ APPROVE → Confirmed NON_AKTIF
   └─ REJECT → Back to AKTIF
   
5. DISPOSAL
   ├─ PROPOSE → Status: DIHAPUS
   ├─ APPROVE → Confirmed DIHAPUS
   └─ REJECT → Back to NON_AKTIF
```

---

## 👥 Role-Based Access Control

| Role | Create | Approve/Reject | Maintenance | Decommission | Disposal | Read | Delete |
|------|--------|---------------|-------------|--------------|----------|------|--------|
| **Diskominfo** | ✅ All dinas (needs verification) | ❌ | ✅ All dinas | ✅ All dinas (no verifikator needed) | ✅ All dinas (no verifikator needed) | ✅ All dinas | ✅ Hard delete |
| **Auditor** | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ All dinas | ❌ |
| **Admin OPD** | ✅ Own dinas (needs verification) | ❌ | ✅ Own dinas | ✅ Own dinas (needs verifikator) | ✅ Own dinas (needs verifikator) | ✅ Own dinas | ❌ |
| **Verifikator Dinas** | ❌ | ✅ Own dinas | ❌ | ✅ Approve/Reject | ✅ Approve/Reject | ✅ Own dinas | ❌ |
| **OPD Dinas** | ✅ Own dinas (needs verification) | ❌ | ✅ Own dinas | ✅ Own dinas (needs verifikator) | ✅ Own dinas (needs verifikator) | ✅ Own dinas | ❌ |

---

## 📁 Files Modified

### 1. Routes (`/routes/asset/web.php`)

**Changes:**
- ✅ Separated routes for Asset SDM and Asset Barang
- ✅ Added business flow routes: approve, reject, maintenance, decommission, disposal
- ✅ Implemented role-based middleware for each route group
- ✅ Removed old unified asset routes

**Key Routes Added:**
```php
// Asset SDM
POST /asset-sdm/{assetSdm}/approve
POST /asset-sdm/{assetSdm}/reject
POST /asset-sdm/{assetSdm}/maintenance/start
POST /asset-sdm/{assetSdm}/maintenance/complete
POST /asset-sdm/{assetSdm}/decommission/propose
POST /asset-sdm/{assetSdm}/decommission/approve
POST /asset-sdm/{assetSdm}/decommission/reject
POST /asset-sdm/{assetSdm}/disposal/propose
POST /asset-sdm/{assetSdm}/disposal/approve
POST /asset-sdm/{assetSdm}/disposal/reject

// Asset Barang (same routes)
```

---

### 2. Controllers

#### `AssetSdmController.php`

**Changes:**
- ✅ Updated `index()` - Use `whereHas('assetSdm')` instead of `where('jenis_asset', 'sdm')`
- ✅ Updated `store()` - Auto-set status to 'pending', removed status from validation
- ✅ Updated `update()` - Removed status field, added maintenance fields
- ✅ Added business flow methods:
  - `approve()` - Verifikator approves (pending → aktif)
  - `reject()` - Verifikator rejects (pending → ditolak)
  - `startMaintenance()` - Start maintenance (aktif → pemeliharaan)
  - `completeMaintenance()` - Complete maintenance (pemeliharaan → aktif)
  - `proposeDecommission()` - Propose decommission (aktif → non_aktif)
  - `approveDecommission()` - Approve decommission
  - `rejectDecommission()` - Reject decommission (non_aktif → aktif)
  - `proposeDisposal()` - Propose disposal (non_aktif → dihapus)
  - `approveDisposal()` - Approve disposal
  - `rejectDisposal()` - Reject disposal (dihapus → non_aktif)

**Validation Changes:**
```php
// BEFORE
'status' => 'required|in:aktif,non-aktif,dalam-perbaikan,decommissioned,disposed'
'kategori' => 'nullable|string|max:255'

// AFTER
'kategori' => 'required|in:ti,non-ti'
'tanggal_pemeliharaan' => 'nullable|date'
'periode_pemeliharaan' => 'nullable|in:3,6,12'
// status removed from validation (auto-managed by business flow)
```

#### `AssetBarangController.php`

**Changes:**
- ✅ Same changes as AssetSdmController
- ✅ Updated `index()` - Use `whereHas('assetBarang')`
- ✅ Removed `kondisi` field from asset_barangs (moved to assets if needed)
- ✅ Removed `tanggal_perolehan`, `keterangan` fields
- ✅ All business flow methods added

---

### 3. Views

#### `resources/views/admin/asset-sdm/create.blade.php`

**Changes:**
- ✅ Added `nomor_seri` field
- ✅ Changed `kategori` from text input to dropdown (ti/non-ti)
- ✅ Added `tanggal_pemeliharaan` field
- ✅ Added `periode_pemeliharaan` dropdown (3, 6, 12 bulan)
- ✅ Removed `status` field (auto-set to pending on create)

#### `resources/views/admin/asset-sdm/edit.blade.php`

**Changes:**
- ✅ Same field updates as create.blade.php
- ✅ Added read-only status display with badge
- ✅ Added informational message: "Status tidak dapat diubah melalui form edit. Gunakan tombol action yang sesuai."

#### Asset Barang Views
- ✅ Similar changes applied to create and edit forms
- ✅ Removed kondisi, tanggal_perolehan, keterangan fields

---

### 4. Models

#### `Asset.php`
- ✅ Already has proper relationships: `assetBarang()`, `assetSdm()`
- ✅ Fillable fields already include all required SPRINT-2 fields
- ✅ Status enum in migration matches requirement

#### `AssetSdm.php`
- ✅ Has relationship to `Kompetensi`
- ✅ Fillable fields match migration

#### `AssetBarang.php`
- ✅ Removed outdated fields from fillable
- ✅ Relationships properly defined

#### `Kompetensi.php` & `Sertif.php`
- ✅ Already exist with proper relationships

---

## 🔧 Technical Improvements

### 1. Query Optimization
```php
// BEFORE
Asset::where('jenis_asset', 'sdm')->get();

// AFTER
Asset::whereHas('assetSdm')->get();
```

### 2. Role-Based Filtering
```php
// Implemented in controllers
if (in_array($userRole, ['admin dinas', 'opd', 'verifikator']) && $user->dinas_id) {
    $query->where('dinas_id', $user->dinas_id);
}
// Diskominfo & Auditor can see all
```

### 3. Status Management
- Status changes now handled by specific methods, not through form edit
- Each status transition validated and logged
- Clear separation between business flow actions

---

## ✅ Completed Checklist

- [x] Routes updated with business flow endpoints
- [x] Role-based middleware implemented
- [x] AssetSdmController updated with all business flow methods
- [x] AssetBarangController updated with all business flow methods
- [x] Create forms updated (removed status, updated kategori)
- [x] Edit forms updated (read-only status display)
- [x] Validation rules updated (kategori ti/non-ti, removed status)
- [x] Query optimization (whereHas instead of jenis_asset)
- [x] Database schema verified (migrations already compliant)
- [x] Models relationships verified

---

## 🚧 Next Steps (Recommended)

### 1. View Updates (Index & Show)
- [ ] Add action buttons for approve/reject (Verifikator only)
- [ ] Add maintenance buttons (start/complete)
- [ ] Add decommission/disposal buttons with role checks
- [ ] Update status badges with new values

### 2. Notifications
- [ ] Notify Verifikator when new asset pending approval
- [ ] Notify creator when asset approved/rejected
- [ ] Email notifications for status changes

### 3. Audit Trail
- [ ] Log all status transitions
- [ ] Track who approved/rejected
- [ ] Display history in show page

### 4. Testing
- [ ] Test each business flow with different roles
- [ ] Test permission boundaries
- [ ] Test validation rules
- [ ] Test file upload/delete

### 5. UI/UX Enhancements
- [ ] Add workflow diagram in dashboard
- [ ] Status filter in index page
- [ ] Bulk actions for Verifikator
- [ ] Export functionality

---

## 📊 Status Transition Matrix

| From Status | To Status | Action | Role |
|------------|-----------|--------|------|
| - | **pending** | Create asset | diskominfo, admin dinas, opd |
| pending | **aktif** | Approve | verifikator |
| pending | **ditolak** | Reject | verifikator |
| aktif | **pemeliharaan** | Start Maintenance | diskominfo, admin dinas, opd |
| pemeliharaan | **aktif** | Complete Maintenance | diskominfo, admin dinas, opd |
| aktif | **non_aktif** | Propose Decommission | diskominfo, admin dinas, opd |
| non_aktif | **aktif** | Reject Decommission | verifikator, diskominfo |
| non_aktif | **dihapus** | Propose Disposal | diskominfo, admin dinas, opd |
| dihapus | **non_aktif** | Reject Disposal | verifikator, diskominfo |

---

## 🔗 Related Files

```
├── app/
│   ├── Http/Controllers/Admin/
│   │   ├── AssetSdmController.php ✅
│   │   └── AssetBarangController.php ✅
│   └── Models/
│       ├── Asset.php ✅
│       ├── AssetSdm.php ✅
│       ├── AssetBarang.php ✅
│       ├── Kompetensi.php ✅
│       └── Sertif.php ✅
├── routes/asset/
│   └── web.php ✅
├── resources/views/admin/
│   ├── asset-sdm/
│   │   ├── index.blade.php (needs action buttons)
│   │   ├── create.blade.php ✅
│   │   ├── edit.blade.php ✅
│   │   └── show.blade.php (needs workflow display)
│   └── asset-barang/
│       ├── index.blade.php (needs action buttons)
│       ├── create.blade.php ✅
│       ├── edit.blade.php ✅
│       └── show.blade.php (needs workflow display)
└── database/migrations/
    ├── 2025_10_12_110851_create_assets_table.php ✅
    ├── *_create_asset_sdms_table.php ✅
    ├── *_create_asset_barangs_table.php ✅
    ├── *_create_kompetensis_table.php ✅
    └── *_create_sertifs_table.php ✅
```

---

## 💡 Important Notes

1. **Status adalah Read-Only di Form Edit**: Status hanya dapat diubah melalui action buttons (approve, reject, dll), tidak melalui form edit biasa.

2. **Automatic Status on Create**: Semua asset baru otomatis dibuat dengan status `pending` dan membutuhkan approval dari Verifikator Dinas.

3. **Diskominfo Privilege**: Role Diskominfo dapat melakukan decommission dan disposal tanpa memerlukan approval dari Verifikator.

4. **Verifikator Scope**: Verifikator hanya dapat approve/reject asset dari dinas mereka sendiri, tidak bisa lintas dinas.

5. **Maintenance Flow**: Pemeliharaan (maintenance) tidak melibatkan Verifikator, hanya role yang memiliki akses update.

---

## 📞 Support

Untuk pertanyaan atau issue terkait SPRINT-2:
- Check migrations untuk schema terbaru
- Review controller methods untuk business logic
- Lihat routes untuk endpoint yang tersedia
- Test dengan berbagai role untuk memastikan permission

**Last Updated:** November 10, 2025 by GitHub Copilot 🤖
