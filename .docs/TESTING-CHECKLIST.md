# 🧪 Testing Checklist - Post Migration

**Date:** November 10, 2025  
**Migration:** Old `assets.*` routes → New `asset-sdm.*` and `asset-barang.*` routes

---

## ✅ Preparation Completed

- [x] All caches cleared (route, config, view, application)
- [x] Old views backed up to `resources/views/admin/assets.OLD-BACKUP/`
- [x] Sidebar updated for all 8 user roles
- [x] All routes registered and verified

---

## 🚀 Quick Test (Browser)

### 1. **Test Dashboard Access**
```
URL: http://localhost/dashboard
Expected: No "Route [assets.index] not defined" error
Status: [ ] PASSED / [ ] FAILED
```

### 2. **Test Asset Barang Routes**
```
✓ List:   /asset-barang
✓ Create: /asset-barang/create
✓ Show:   /asset-barang/{id}
✓ Edit:   /asset-barang/{id}/edit
```

**Steps:**
1. Login as **Diskominfo**
2. Click menu "Asset Management" → "Asset Barang"
3. Should show list page
4. Click "Tambah Asset"
5. Should show form with:
   - Kategori dropdown (TI/Non-TI)
   - NO status field
   - NO kondisi field
   - Has tanggal_pemeliharaan & periode_pemeliharaan

**Result:** [ ] PASSED / [ ] FAILED

### 3. **Test Asset SDM Routes**
```
✓ List:   /asset-sdm
✓ Create: /asset-sdm/create
✓ Show:   /asset-sdm/{id}
✓ Edit:   /asset-sdm/{id}/edit
```

**Steps:**
1. Click menu "Asset Management" → "Asset SDM"
2. Should show list page
3. Click "Tambah Asset"
4. Should show form with same field structure

**Result:** [ ] PASSED / [ ] FAILED

---

## 👥 Role-Based Testing

### Role: Diskominfo
**Login:** diskominfo@example.com

**Menu Checks:**
- [ ] Can see "Asset Barang" menu
- [ ] Can see "Asset SDM" menu
- [ ] Can create new assets
- [ ] Can edit assets
- [ ] Can approve pending assets

**Test URL:**
```
/asset-barang        → Should see all barang assets
/asset-sdm           → Should see all SDM assets
/asset-barang/create → Should see create form
```

---

### Role: Verifikator
**Login:** verifikator@example.com

**Menu Checks:**
- [ ] Can see "Asset Barang" with submenu:
  - [ ] "Butuh Verifikasi" → filters status=pending
  - [ ] "Semua Asset" → shows all
- [ ] Can see "Asset SDM" with submenu
- [ ] Can approve/reject assets

**Test URL:**
```
/asset-barang?status=pending → Should see only pending barang
/asset-sdm?status=pending    → Should see only pending SDM
```

**Action Test:**
1. Create new asset as Diskominfo
2. Login as Verifikator
3. Check "Butuh Verifikasi" menu
4. Should see newly created asset (status=pending)
5. Click Approve
6. Asset status should change to 'aktif'

**Result:** [ ] PASSED / [ ] FAILED

---

### Role: Auditor
**Login:** auditor@example.com

**Menu Checks:**
- [ ] Can see "Asset Barang" (read-only)
- [ ] Can see "Asset SDM" (read-only)
- [ ] CANNOT see "Tambah Asset" button
- [ ] CANNOT edit assets

**Test URL:**
```
/asset-barang → Should see list without Create button
/asset-sdm    → Should see list without Create button
```

---

### Role: Admin OPD / OPD Dinas
**Login:** opd@example.com

**Menu Checks:**
- [ ] Can see "Asset Barang" (own dinas only)
- [ ] Can see "Asset SDM" (own dinas only)
- [ ] Can create assets for own dinas
- [ ] CANNOT see assets from other dinas

**Filter Test:**
1. Login as Admin OPD (Dinas A)
2. Navigate to /asset-barang
3. Should only see assets with dinas_id = A
4. Create new asset
5. Should auto-set dinas_id = A

**Result:** [ ] PASSED / [ ] FAILED

---

## 🔄 Business Flow Testing

### Test 1: Create → Pending → Approve → Aktif

**Steps:**
1. Login as **Diskominfo**
2. Create new Asset Barang
3. Fill form (kategori: TI, other fields)
4. Submit
5. **Check:** Asset status should be 'pending'
6. Login as **Verifikator**
7. Navigate to "Butuh Verifikasi"
8. **Check:** New asset appears in list
9. Click Approve
10. **Check:** Asset status becomes 'aktif'

**Expected Outcome:**
```
Status flow: pending → aktif ✅
```

**Result:** [ ] PASSED / [ ] FAILED

---

### Test 2: Reject Flow

**Steps:**
1. Create new asset (status=pending)
2. Login as Verifikator
3. Click Reject with reason
4. **Check:** Asset status = 'ditolak'
5. **Check:** Rejection reason stored

**Expected Outcome:**
```
Status flow: pending → ditolak ✅
Reason logged in database ✅
```

**Result:** [ ] PASSED / [ ] FAILED

---

### Test 3: Maintenance Flow

**Steps:**
1. Create and approve asset (status=aktif)
2. Click "Mulai Pemeliharaan"
3. **Check:** Status becomes 'pemeliharaan'
4. **Check:** tanggal_pemeliharaan filled
5. Click "Selesai Pemeliharaan"
6. **Check:** Status back to 'aktif'

**Expected Outcome:**
```
Status flow: aktif → pemeliharaan → aktif ✅
Dates recorded correctly ✅
```

**Result:** [ ] PASSED / [ ] FAILED

---

## 🐛 Error Scenarios

### Test 1: Invalid Route Access
```
Try accessing: /assets/index (old route)
Expected: 404 Not Found
Actual: [ ] 404 / [ ] Error / [ ] Redirect
```

### Test 2: Unauthorized Access
```
Login as Auditor
Try POST to /asset-barang
Expected: 403 Forbidden
Actual: [ ] 403 / [ ] Error
```

### Test 3: Invalid Status Transition
```
Try approve asset that's already aktif
Expected: Error message or redirect
Actual: [ ]
```

---

## 📊 Database Verification

### Check Asset Status Values
```sql
SELECT DISTINCT status FROM asset_barang;
```

**Expected Values:**
- pending
- ditolak
- aktif
- pemeliharaan
- non_aktif
- dihapus

**Should NOT have:**
- menunggu_verifikasi (old value)

**Result:** [ ] PASSED / [ ] FAILED

---

### Check Kategori Values
```sql
SELECT DISTINCT kategori FROM asset_barang;
```

**Expected Values:**
- ti
- non-ti

**Should NOT have:**
- Kategori TI (mixed case)
- Random text values

**Result:** [ ] PASSED / [ ] FAILED

---

## 🔍 Log Verification

### Check Laravel Logs
```bash
tail -f storage/logs/laravel.log
```

**During testing, should NOT see:**
- RouteNotFoundException
- Route [assets.index] not defined
- Method not found errors

**Result:** [ ] PASSED / [ ] FAILED

---

## 📱 UI/UX Checks

### Sidebar Active State
**Test:**
1. Navigate to /asset-barang
2. Check sidebar
3. "Asset Barang" menu should be highlighted

**Result:** [ ] PASSED / [ ] FAILED

---

### Form Field Labels
**Check:**
- [ ] Kategori has label "Kategori"
- [ ] Dropdown shows "TI" and "Non-TI" options
- [ ] No "Status" field in create form
- [ ] "Tanggal Pemeliharaan" field exists
- [ ] "Periode Pemeliharaan" dropdown (3/6/12 bulan)

---

### Responsive Design
**Test on:**
- [ ] Desktop (1920x1080)
- [ ] Tablet (768px)
- [ ] Mobile (375px)

---

## ✅ Final Checklist

- [ ] All routes working (no 404)
- [ ] All roles can access permitted pages
- [ ] Create asset sets status=pending
- [ ] Verifikator can approve/reject
- [ ] Maintenance flow works
- [ ] No RouteNotFoundException errors
- [ ] Sidebar navigation correct
- [ ] Forms have correct fields
- [ ] Database values are clean
- [ ] Logs are clean

---

## 🎯 Success Criteria

**Application is ready when:**
1. ✅ Zero routing errors
2. ✅ All 8 user roles can navigate menus
3. ✅ Business flow works (create → approve → aktif)
4. ✅ Forms have correct fields (kategori dropdown, no status)
5. ✅ Old views backed up and not accessible

---

## 📝 Notes

**Backup Location:**
```
resources/views/admin/assets.OLD-BACKUP/
```

**Active Views:**
```
resources/views/admin/asset-sdm/
resources/views/admin/asset-barang/
```

**Route Prefix:**
- Asset SDM: `/asset-sdm/*`
- Asset Barang: `/asset-barang/*`

---

**Tested By:** _________________  
**Date:** _________________  
**Overall Status:** [ ] PASSED / [ ] FAILED  
**Notes:** _________________
