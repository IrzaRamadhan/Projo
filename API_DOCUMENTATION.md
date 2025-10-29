# Arise Digital App - API Documentation

## Overview
API documentation for Arise Digital App - Comprehensive Asset Management System with Account Management and FAQ features.

## Base URL
```
http://localhost:8000/api
```

## Swagger/OpenAPI Documentation
Access the interactive API documentation at:
```
http://localhost:8000/api/documentation
```

## Authentication
This API uses JWT (JSON Web Token) authentication. Include the token in the Authorization header:
```
Authorization: Bearer {your-token}
```

## Available Endpoints

### 🔐 Authentication
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST | `/api/login` | User login | No |
| POST | `/api/register` | User registration | No |
| POST | `/api/logout` | User logout | Yes |
| POST | `/api/refresh` | Refresh JWT token | Yes |
| GET | `/api/me` | Get current user info | Yes |

### 📊 Dashboard
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/dashboard` | Get dashboard data | Yes |
| GET | `/api/dashboard/stats` | Get dashboard statistics | Yes |

### 👥 Account Management
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/account-management` | Get all users (paginated) | Yes |
| GET | `/api/account-management/{id}` | Get specific user | Yes |
| POST | `/api/account-management` | Create new user | Yes |
| PUT | `/api/account-management/{id}` | Update user | Yes |
| DELETE | `/api/account-management/{id}` | Delete user | Yes |
| GET | `/api/account-management/roles` | Get all roles | Yes |
| GET | `/api/account-management/penanggung-jawab` | Get eligible users for penanggung jawab | Yes |

### ❓ FAQ Bantuan
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/faq-bantuan` | Get all FAQs (paginated) | Yes |
| GET | `/api/faq-bantuan/{id}` | Get specific FAQ | Yes |
| POST | `/api/faq-bantuan` | Create new FAQ | Yes |
| PUT | `/api/faq-bantuan/{id}` | Update FAQ | Yes |
| DELETE | `/api/faq-bantuan/{id}` | Delete FAQ | Yes |
| GET | `/api/faq-bantuan/roles` | Get all roles | Yes |

### 📦 Assets
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/assets` | Get all assets (with filters) | Yes |
| GET | `/api/assets/{id}` | Get specific asset | Yes |
| POST | `/api/assets` | Create new asset | Yes |
| PUT | `/api/assets/{id}` | Update asset | Yes |
| DELETE | `/api/assets/{id}` | Soft delete asset (status: akan-dihapus) | Yes |
| DELETE | `/api/assets/{id}/force` | Permanently delete asset | Yes |
| POST | `/api/assets/{id}/approve` | Approve asset (set status to aktif) | Yes |
| POST | `/api/assets/{id}/reject` | Reject asset (set status to ditolak) | Yes |

#### Asset Filters
Available query parameters for `/api/assets`:
- `kategori`: Filter by category (ti/non-ti)
- `sub_kategori_id`: Filter by sub-category ID
- `lokasi_id`: Filter by location ID
- `penanggungjawab`: Filter by person in charge (user ID)
- `unit_kerja_id`: Filter by work unit ID
- `vendor_id`: Filter by vendor ID
- `status`: Filter by status (aktif/maintenance/end-of-life/akan-dihapus/pending/ditolak)
- `status_verifikasi`: Filter by verification status

### 🏷️ Roles
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/roles` | Get all roles | No |
| GET | `/api/roles/{id}` | Get specific role | No |

Available Roles (from RoleSeeder):
1. **diskominfo** - Full admin access
2. **opd** - OPD user access
3. **verificator** - Asset verification access
4. **auditor** - System audit access

### 🏢 Vendors
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/vendors` | Get all vendors (paginated) | No |
| GET | `/api/vendors/{id}` | Get specific vendor | No |
| POST | `/api/vendors-admin` | Create new vendor | Yes |
| PUT | `/api/vendors-admin/{id}` | Update vendor | Yes |
| DELETE | `/api/vendors-admin/{id}` | Delete vendor | Yes |

### 📍 Lokasi
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/lokasi` | Get all locations (paginated) | No |
| GET | `/api/lokasi/{id}` | Get specific location | No |
| POST | `/api/lokasi-admin` | Create new location | Yes |
| PUT | `/api/lokasi-admin/{id}` | Update location | Yes |
| DELETE | `/api/lokasi-admin/{id}` | Delete location | Yes |

### 📂 Sub Kategori
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/sub-kategori` | Get all sub-categories | No |
| GET | `/api/sub-kategori/{id}` | Get specific sub-category | No |
| GET | `/api/sub-kategori/by-kategori/{kategori}` | Get sub-categories by category (ti/non-ti) | No |

### 🏛️ Dinas
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/dinas` | Get all departments | No |
| GET | `/api/dinas/{id}` | Get specific department | No |

### 🏢 Unit Kerja
| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/unit-kerja` | Get all work units | No |
| GET | `/api/unit-kerja/{id}` | Get specific work unit | No |

## Response Format

### Success Response
```json
{
    "status": "success",
    "message": "Operation completed successfully",
    "data": {
        // Response data
    }
}
```

### Error Response
```json
{
    "status": "error",
    "message": "Error description",
    "errors": {
        // Validation errors (if any)
    }
}
```

### Paginated Response
```json
{
    "status": "success",
    "message": "Data retrieved successfully",
    "data": {
        "current_page": 1,
        "data": [...],
        "per_page": 10,
        "total": 100,
        "last_page": 10,
        "from": 1,
        "to": 10
    }
}
```

## Asset Status Flow

### For Diskominfo Users
When creating an asset:
- `status`: Automatically set to `aktif`
- `status_verifikasi`: Automatically set to `disetujui`
- `verifikator_id`: Set to current user (self-verified)

### For OPD and Other Users
When creating an asset:
- `status`: Automatically set to `pending`
- `status_verifikasi`: Set to `menunggu_verifikasi`
- Requires verification from verificator/diskominfo

### Verification Process
1. **Approve**: `POST /api/assets/{id}/approve`
   - Changes `status_verifikasi` to `disetujui`
   - Changes `status` to `aktif`
   - Sets `verifikator_id` and `tanggal_verifikasi`

2. **Reject**: `POST /api/assets/{id}/reject`
   - Changes `status_verifikasi` to `ditolak`
   - Changes `status` to `ditolak`
   - Sets `verifikator_id` and `tanggal_verifikasi`

## Asset Status Values
- `aktif`: Active asset
- `maintenance`: Under maintenance
- `end-of-life`: End of life
- `akan-dihapus`: Marked for deletion (soft delete)
- `pending`: Pending verification
- `ditolak`: Rejected

## Asset Condition Values
- `baik`: Good condition
- `rusak-ringan`: Minor damage
- `rusak-berat`: Major damage

## Asset Categories
- `ti`: IT/Technology assets
- `non-ti`: Non-IT assets

## Testing Credentials
Based on UserSeeder:

| Email | Password | Role | Access Level |
|-------|----------|------|--------------|
| diskominfo@example.com | password | Diskominfo | Full admin access, auto-verified assets |
| opd@example.com | password | OPD | Limited access, requires asset verification |
| verificator@example.com | password | Verificator | Can verify assets |
| auditor@example.com | password | Auditor | Can audit system, view reports |

## File Upload
For asset attachments (`lampiran_file`):
- Supported formats: jpg, jpeg, png, pdf, doc, docx
- Maximum size: 2MB
- Stored in: `storage/app/public/images/lampiran_aset/`

## Search & Filter Examples

### Search Users
```
GET /api/account-management?search=john&role_id=2&status=Active
```

### Search FAQs
```
GET /api/faq-bantuan?search=login&role_id=1
```

### Filter Assets
```
GET /api/assets?kategori=ti&status=aktif&lokasi_id=1
```

### Search Vendors
```
GET /api/vendors?search=PT&per_page=20
```

### Search Locations
```
GET /api/lokasi?search=Gedung&per_page=15
```

## Rate Limiting
- Public endpoints: No rate limit
- Authenticated endpoints: Standard rate limit applies

## Error Codes
- `200`: Success
- `201`: Created
- `400`: Bad Request
- `401`: Unauthorized
- `403`: Forbidden
- `404`: Not Found
- `422`: Validation Error
- `500`: Internal Server Error

## Development

### Generate API Documentation
```bash
php artisan l5-swagger:generate
```

### Clear API Documentation Cache
```bash
php artisan l5-swagger:generate --force
```

## Support
For API support and questions, contact: admin@arisedigital.com

## Version
Current API Version: 1.0.0

## License
Apache 2.0
