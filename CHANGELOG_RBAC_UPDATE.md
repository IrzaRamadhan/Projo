# Change Log - Role-Based Access Control Update

## Update Summary
Fitur Change Log sekarang telah dilengkapi dengan **Role-Based Access Control (RBAC)** yang membatasi data changelog:
- **Diskominfo**: Dapat melihat SEMUA changelog dari semua user
- **User Lainnya**: Hanya dapat melihat changelog milik mereka sendiri

## Changes Made

### 1. Controller Update
**File**: `app/Http/Controllers/ChangeLogController.php`

#### Method `index()`
- Menambahkan filter berdasarkan `role_id` user yang login
- Logic filtering:
  - **Diskominfo (role_id = 1)**: Lihat semua logs dari semua user
  - **Semua role lainnya**: Hanya lihat logs milik user itu sendiri (`user_id = current_user.id`)

#### Method `show($id)`
- Menambahkan authorization check sebelum menampilkan detail
- Jika user mencoba akses log yang bukan miliknya → Error 403 (kecuali Diskominfo)

### 2. View Updates
**File**: `resources/views/changelog/index.blade.php`

#### Added Features:
1. **Dynamic Subtitle** - Menjelaskan scope data berdasarkan role:
   - Diskominfo: "Semua aktivitas dan perubahan yang terjadi dalam sistem"
   - User lainnya: "Menampilkan aktivitas Anda sendiri"

2. **Scope Badge** - Visual indicator di header:
   - Green badge "Scope: All Users" untuk Diskominfo
   - Blue badge "Scope: My Activity" untuk user lainnya

3. **Info Alert Box** - Notifikasi di atas tabel yang menjelaskan:
   - Diskominfo: Success box (green) - "Anda dapat melihat semua aktivitas dari seluruh user dalam sistem"
   - User lainnya: Info box (blue) - "Anda hanya dapat melihat aktivitas Anda sendiri dalam change log"

## Role Permission Matrix

| Role ID | Role Name      | Access Scope                          | Can See All? |
|---------|----------------|---------------------------------------|--------------|
| 1       | Diskominfo     | All users' logs                       | ✅ Yes       |
| 2       | OPD            | Only own logs                         | ❌ No        |
| 3       | Verifikator    | Only own logs                         | ❌ No        |
| 4       | Auditor        | Only own logs                         | ❌ No        |
| 5       | Admin Dinas    | Only own logs                         | ❌ No        |
| 6       | Staff Dinas    | Only own logs                         | ❌ No        |

## Technical Implementation

### Database Queries
```php
// For all users except Diskominfo
if ($currentUser->role_id != 1) {
    $query->where('user_id', $currentUser->id);
}
```

### Authorization Check (Detail Page)
```php
// Returns 403 if unauthorized (except for Diskominfo)
if ($currentUser->role_id != 1) {
    if ($log->user_id != $currentUser->id) {
        abort(403, 'Anda tidak memiliki akses untuk melihat log ini.');
    }
}
```

## Security Features
1. ✅ **Server-side filtering** - Data di-filter di controller, bukan hanya di view
2. ✅ **Authorization on detail page** - User tidak bisa bypass dengan langsung akses URL
3. ✅ **Consistent filtering** - Filter diterapkan di index, search, dan action_types
4. ✅ **Error handling** - Proper 403 response untuk unauthorized access

## Testing Scenarios

### Test Case 1: Diskominfo User
- Login sebagai Diskominfo user (role_id = 1)
- Akses `/changelog`
- **Expected**: Melihat SEMUA logs dari semua user
- **Badge**: "Scope: All Users" (green)
- **Alert**: Success box berwarna hijau

### Test Case 2: OPD/Verifikator/Auditor/Admin/Staff User
- Login sebagai user dengan role_id selain 1 (misalnya OPD)
- Akses `/changelog`
- **Expected**: Hanya melihat logs milik user tersebut sendiri
- **Badge**: "Scope: My Activity" (blue)
- **Alert**: Info box berwarna biru

### Test Case 3: Unauthorized Detail Access
- Login sebagai OPD user (user_id = 2)
- Coba akses `/changelog/{id}` dimana log tersebut milik user lain (user_id = 3)
- **Expected**: Error 403 "Anda tidak memiliki akses untuk melihat log ini."

### Test Case 4: Diskominfo Can Access Any Log
- Login sebagai Diskominfo user
- Akses `/changelog/{id}` dari user manapun
- **Expected**: Berhasil melihat detail log

## Benefits
1. ✅ **Data Privacy** - User hanya melihat data yang relevan dengan scope mereka
2. ✅ **Better UX** - Tidak overwhelm dengan data yang tidak relevan
3. ✅ **Security** - Mencegah information disclosure
4. ✅ **Compliance** - Sesuai dengan prinsip least privilege
5. ✅ **Clear Communication** - User tahu scope akses mereka melalui badge & alert

## Files Modified
1. `app/Http/Controllers/ChangeLogController.php`
2. `resources/views/changelog/index.blade.php`
3. `CHANGELOG_FEATURE.md` (documentation)

## Dependencies
- Requires proper relationship setup:
  - `User::role()` - BelongsTo relationship
  - `User::dinas()` - BelongsTo relationship
  - `UserLog::user()` - BelongsTo relationship
  - `Role::name` - Role name field
  - `Dinas::nama` - Dinas name field

## Future Improvements (Optional)
1. Add role-based export permissions
2. Add audit trail for who accessed which logs
3. Add notification when someone tries to access unauthorized logs
4. Add admin panel to configure role permissions
5. Add cache for role checks to improve performance
