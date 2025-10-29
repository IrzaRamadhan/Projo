# Asset Lifecycle Management - Dokumentasi

## Overview

Sistem Asset Lifecycle Management mengimplementasikan workflow lengkap untuk pengelolaan aset dari fase operasi hingga disposal, sesuai dengan diagram BPMN yang telah ditentukan.

## Lifecycle Phases

### 1. **Operation Phase** 
Asset dalam kondisi aktif dan operasional.
- Status: `lifecycle_phase = 'operation'`
- Status asset: `status = 'aktif'`

### 2. **Maintenance Phase**
Asset sedang dalam pemeliharaan.
- Status: `lifecycle_phase = 'maintenance'`
- Status asset: `status = 'maintenance'`

### 3. **Decommission Phase**
Asset telah dinonaktifkan dan menunggu disposal.
- Status: `lifecycle_phase = 'decommission'`
- Status asset: `status = 'nonaktif'`

### 4. **Disposed Phase**
Asset telah di-dispose dan keluar dari sistem.
- Status: `lifecycle_phase = 'disposed'`
- Status asset: `status = 'nonaktif'`

## Workflow Diagram

```
┌──────────────┐
│   OPERATION  │ ◄─────────────────┐
│   (Active)   │                   │
└──────┬───────┘                   │
       │                           │
       │ Update if needed          │
       ▼                           │
┌──────────────┐                   │
│ MAINTENANCE  │                   │
│              │                   │
└──────┬───────┘                   │
       │                           │
       │ Asset still useable?      │
       ▼                           │
┌──────────────┐                   │
│   Propose    │                   │
│ Decommission │                   │
└──────┬───────┘                   │
       │                           │
       ▼                           │
┌──────────────┐                   │
│   Verify     │──── no ───────────┘
│ Decommission │
└──────┬───────┘
       │ yes
       ▼
┌──────────────┐
│ DECOMMISSION │
│  (Inactive)  │
└──────┬───────┘
       │
       │ Propose Disposal
       ▼
┌──────────────┐
│   Verify     │──── no ────┐
│   Disposal   │            │ (remain nonactive)
└──────┬───────┘            │
       │ yes                │
       ▼                    │
┌──────────────┐            │
│   DISPOSED   │ ◄──────────┘
│   (Removed)  │
└──────────────┘
```

## API Endpoints

### Base URL
```
/api/assets
```

### 1. Start Maintenance
**POST** `/api/assets/{asset}/lifecycle/maintenance/start`

Memindahkan asset dari operation ke maintenance phase.

**Request:**
```json
{
  "notes": "Pemeliharaan rutin bulanan"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Asset berhasil dipindahkan ke maintenance",
  "data": {
    "id": 1,
    "nama_aset": "Laptop Dell XPS 13",
    "lifecycle_phase": "maintenance",
    "status": "maintenance",
    "lifecycleLogs": [...]
  }
}
```

**Authorization:** OPD, Dinas

---

### 2. Complete Maintenance
**POST** `/api/assets/{asset}/lifecycle/maintenance/complete`

Menyelesaikan maintenance dan mengembalikan asset ke operation.

**Request:**
```json
{
  "notes": "Maintenance selesai, kondisi baik"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Maintenance selesai, asset kembali ke operasional",
  "data": {
    "id": 1,
    "lifecycle_phase": "operation",
    "status": "aktif",
    "tanggal_pemeliharaan": "2025-10-28"
  }
}
```

**Authorization:** OPD, Dinas

---

### 3. Propose Decommission
**POST** `/api/assets/{asset}/lifecycle/decommission/propose`

Mengajukan asset untuk decommission.

**Request:**
```json
{
  "reason": "Asset sudah berumur 10 tahun, tidak efisien lagi",
  "is_useable": false
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Decommission berhasil diajukan, menunggu verifikasi",
  "data": {
    "id": 1,
    "decommission_status": "pending",
    "decommission_reason": "Asset sudah berumur 10 tahun...",
    "is_useable": false,
    "decommissionProposer": {
      "id": 5,
      "name": "John Doe"
    }
  }
}
```

**Authorization:** OPD, Dinas

---

### 4. Verify Decommission
**POST** `/api/assets/{asset}/lifecycle/decommission/verify`

Memverifikasi pengajuan decommission (Verificator only).

**Request:**
```json
{
  "approved": true,
  "notes": "Disetujui, asset memang tidak layak pakai"
}
```

**Response (Approved - Not Useable):**
```json
{
  "status": "success",
  "message": "Decommission disetujui",
  "data": {
    "id": 1,
    "lifecycle_phase": "decommission",
    "status": "nonaktif",
    "decommission_status": "verified"
  }
}
```

**Response (Approved - Still Useable):**
```json
{
  "status": "success",
  "message": "Decommission disetujui",
  "data": {
    "id": 1,
    "lifecycle_phase": "operation",
    "status": "aktif",
    "decommission_status": "verified"
  }
}
```

**Response (Rejected):**
```json
{
  "status": "success",
  "message": "Decommission ditolak",
  "data": {
    "id": 1,
    "lifecycle_phase": "operation",
    "decommission_status": "rejected"
  }
}
```

**Authorization:** Verificator only

---

### 5. Propose Disposal
**POST** `/api/assets/{asset}/lifecycle/disposal/propose`

Mengajukan asset untuk disposal (harus sudah decommission & verified).

**Request:**
```json
{
  "reason": "Asset tidak dapat diperbaiki, rusak permanen",
  "method": "dimusnahkan"
}
```

**Disposal Methods:**
- `dijual` - Dijual ke pihak lain
- `dihibah` - Dihibahkan
- `dimusnahkan` - Dimusnahkan
- `lainnya` - Metode lain

**Response:**
```json
{
  "status": "success",
  "message": "Disposal berhasil diajukan, menunggu verifikasi",
  "data": {
    "id": 1,
    "disposal_status": "pending",
    "disposal_reason": "Asset tidak dapat diperbaiki...",
    "disposal_method": "dimusnahkan",
    "disposalProposer": {
      "id": 5,
      "name": "John Doe"
    }
  }
}
```

**Authorization:** OPD, Dinas

---

### 6. Verify Disposal
**POST** `/api/assets/{asset}/lifecycle/disposal/verify`

Memverifikasi pengajuan disposal (Verificator only).

**Request:**
```json
{
  "approved": true,
  "notes": "Disetujui untuk dimusnahkan"
}
```

**Response (Approved):**
```json
{
  "status": "success",
  "message": "Disposal disetujui",
  "data": {
    "id": 1,
    "lifecycle_phase": "disposed",
    "disposal_status": "verified"
  }
}
```

**Response (Rejected):**
```json
{
  "status": "success",
  "message": "Disposal ditolak",
  "data": {
    "id": 1,
    "lifecycle_phase": "decommission",
    "disposal_status": "rejected"
  }
}
```

**Authorization:** Verificator only

---

### 7. Complete Disposal
**POST** `/api/assets/{asset}/lifecycle/disposal/complete`

Menyelesaikan proses disposal (asset benar-benar di-dispose).

**Request:**
```json
{
  "notes": "Asset telah dimusnahkan pada 28 Oktober 2025"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Disposal process selesai",
  "data": {
    "id": 1,
    "disposal_status": "completed",
    "disposed_at": "2025-10-28T10:30:00"
  }
}
```

**Authorization:** OPD, Dinas

---

### 8. Reactivate Asset
**POST** `/api/assets/{asset}/lifecycle/reactivate`

Mengaktifkan kembali asset yang decommissioned.

**Request:**
```json
{
  "notes": "Asset diperbaiki dan siap digunakan kembali"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Asset berhasil direaktivasi",
  "data": {
    "id": 1,
    "lifecycle_phase": "operation",
    "status": "aktif",
    "is_useable": true
  }
}
```

**Authorization:** OPD, Dinas

---

### 9. Get Lifecycle History
**GET** `/api/assets/{asset}/lifecycle/history`

Mendapatkan riwayat lifecycle asset.

**Response:**
```json
{
  "status": "success",
  "data": {
    "asset": {
      "id": 1,
      "nama_aset": "Laptop Dell XPS 13",
      "lifecycle_phase": "operation"
    },
    "history": [
      {
        "id": 10,
        "action": "maintenance_complete",
        "action_text": "Maintenance selesai",
        "from_phase": "maintenance",
        "to_phase": "operation",
        "notes": "Maintenance selesai, kondisi baik",
        "user": {
          "id": 5,
          "name": "John Doe"
        },
        "created_at": "2025-10-28T10:00:00"
      },
      {
        "id": 9,
        "action": "maintenance_start",
        "action_text": "Maintenance dimulai",
        "from_phase": "operation",
        "to_phase": "maintenance",
        "notes": "Pemeliharaan rutin",
        "user": {
          "id": 5,
          "name": "John Doe"
        },
        "created_at": "2025-10-25T08:00:00"
      }
    ]
  }
}
```

**Authorization:** All authenticated users

---

### 10. Get Pending Verifications
**GET** `/api/assets/lifecycle/pending-verifications`

Mendapatkan daftar asset yang menunggu verifikasi (untuk Verificator).

**Response:**
```json
{
  "status": "success",
  "data": {
    "pending_decommissions": [
      {
        "id": 15,
        "nama_aset": "Laptop Lenovo T480",
        "kode_bmd": "BMD-2025-001",
        "decommission_status": "pending",
        "decommission_reason": "Asset terlalu tua",
        "is_useable": false,
        "decommissionProposer": {
          "id": 8,
          "name": "Jane Smith"
        },
        "dinas": {
          "id": 2,
          "nama": "Dinas Pendidikan"
        }
      }
    ],
    "pending_disposals": [
      {
        "id": 22,
        "nama_aset": "Printer HP LaserJet",
        "kode_bmd": "BMD-2024-055",
        "disposal_status": "pending",
        "disposal_reason": "Rusak permanen",
        "disposal_method": "dimusnahkan",
        "disposalProposer": {
          "id": 10,
          "name": "Bob Wilson"
        },
        "dinas": {
          "id": 3,
          "nama": "Dinas Kesehatan"
        }
      }
    ]
  }
}
```

**Authorization:** Verificator only

---

## Database Schema

### Assets Table (Additional Fields)

```sql
lifecycle_phase ENUM('operation', 'maintenance', 'decommission', 'disposed') DEFAULT 'operation'
is_useable BOOLEAN DEFAULT true
decommission_proposer_id BIGINT (FK to users)
decommission_proposed_at TIMESTAMP
decommission_reason TEXT
decommission_status ENUM('pending', 'verified', 'rejected')
disposal_proposer_id BIGINT (FK to users)
disposal_proposed_at TIMESTAMP
disposal_reason TEXT
disposal_method TEXT
disposal_status ENUM('pending', 'verified', 'rejected', 'completed')
disposed_at TIMESTAMP
```

### Asset Lifecycle Logs Table

```sql
id BIGINT PRIMARY KEY
asset_id BIGINT (FK to assets)
user_id BIGINT (FK to users)
action ENUM(...)
from_phase VARCHAR
to_phase VARCHAR
notes TEXT
metadata JSON
created_at TIMESTAMP
updated_at TIMESTAMP
```

## Action Types

- `operation_start` - Asset mulai operasi
- `maintenance_start` - Maintenance dimulai
- `maintenance_complete` - Maintenance selesai
- `decommission_proposed` - Decommission diajukan
- `decommission_verified` - Decommission diverifikasi
- `decommission_rejected` - Decommission ditolak
- `disposal_proposed` - Disposal diajukan
- `disposal_verified` - Disposal diverifikasi
- `disposal_rejected` - Disposal ditolak
- `disposal_completed` - Asset telah di-dispose
- `reactivated` - Asset direaktivasi
- `data_updated` - Data asset diupdate

## Role Permissions

### OPD / Dinas
- ✅ Start/Complete Maintenance
- ✅ Propose Decommission
- ✅ Propose Disposal
- ✅ Reactivate Asset
- ✅ View Lifecycle History
- ❌ Verify Decommission/Disposal

### Verificator
- ✅ View Lifecycle History
- ✅ Verify Decommission
- ✅ Verify Disposal
- ✅ View Pending Verifications
- ❌ Propose actions (read-only verification)

### Admin/Diskominfo
- ✅ All permissions

## Notifications

### Decommission Proposed
- **Trigger:** Saat OPD/Dinas propose decommission
- **Recipient:** Semua Verificator
- **Channel:** Email + Database
- **Content:** Detail asset, reason, proposer

### Disposal Proposed
- **Trigger:** Saat OPD/Dinas propose disposal
- **Recipient:** Semua Verificator
- **Channel:** Email + Database
- **Content:** Detail asset, reason, method, proposer

## Business Rules

1. **Asset harus dalam phase 'operation' atau 'maintenance'** untuk dapat diajukan decommission
2. **Asset harus dalam phase 'decommission' dan status 'verified'** untuk dapat diajukan disposal
3. **Hanya Verificator** yang dapat memverifikasi decommission/disposal
4. **Jika asset 'is_useable = true'** saat decommission disetujui, asset tetap di operation phase
5. **Jika asset 'is_useable = false'** saat decommission disetujui, asset pindah ke decommission phase
6. **Asset yang disposed tidak dapat direaktivasi**, hanya asset decommissioned yang bisa
7. **Setiap aksi lifecycle** akan dicatat dalam asset_lifecycle_logs

## Migration Commands

```bash
# Run migrations
php artisan migrate

# Rollback lifecycle migrations only
php artisan migrate:rollback --step=2
```

## Testing Examples

### Postman Collection

Import collection dari `/postman-collection.json` dan tambahkan:

**Environment Variables:**
```
base_url: http://localhost:8000
token: <your_jwt_token>
asset_id: <test_asset_id>
```

### cURL Examples

**1. Start Maintenance:**
```bash
curl -X POST http://localhost:8000/api/assets/1/lifecycle/maintenance/start \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"notes": "Pemeliharaan rutin"}'
```

**2. Propose Decommission:**
```bash
curl -X POST http://localhost:8000/api/assets/1/lifecycle/decommission/propose \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "reason": "Asset terlalu tua dan tidak efisien",
    "is_useable": false
  }'
```

**3. Verify Decommission (Verificator):**
```bash
curl -X POST http://localhost:8000/api/assets/1/lifecycle/decommission/verify \
  -H "Authorization: Bearer VERIFICATOR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "approved": true,
    "notes": "Disetujui untuk decommission"
  }'
```

## Error Handling

### Common Error Responses

**400 - Bad Request:**
```json
{
  "status": "error",
  "message": "Asset tidak dapat dipindahkan ke maintenance dari phase saat ini"
}
```

**403 - Forbidden:**
```json
{
  "status": "error",
  "message": "Hanya verificator yang dapat memverifikasi decommission",
  "required_roles": ["verificator"],
  "your_role": "opd"
}
```

**404 - Not Found:**
```json
{
  "status": "error",
  "message": "Asset not found"
}
```

## Support

Untuk pertanyaan atau issue, silakan hubungi tim development.

---
**Version:** 1.0.0  
**Last Updated:** 28 Oktober 2025
