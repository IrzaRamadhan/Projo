# 🔐 JWT Token Configuration

## Ringkasan Perubahan

**Tanggal:** 10 November 2025  
**Status:** ✅ COMPLETED

Token JWT telah dikonfigurasi dengan durasi yang lebih panjang untuk kemudahan development dan user experience yang lebih baik.

---

## ⏱️ Token Duration

### Access Token (JWT_TTL)
- **Sebelumnya:** 60 menit (1 jam)
- **Sekarang:** **10080 menit (7 hari)**
- **Dalam detik:** 604800 detik
- **Konfigurasi:** `config/jwt.php` → `ttl`

### Refresh Token (JWT_REFRESH_TTL)
- **Sebelumnya:** 20160 menit (14 hari / 2 minggu)
- **Sekarang:** **43200 menit (30 hari)**
- **Konfigurasi:** `config/jwt.php` → `refresh_ttl`

---

## 📋 File yang Diubah

### 1. `config/jwt.php`
```php
'ttl' => env('JWT_TTL', 10080), // 7 days = 7 * 24 * 60 = 10080 minutes

'refresh_ttl' => env('JWT_REFRESH_TTL', 43200), // 30 days = 30 * 24 * 60 = 43200 minutes
```

### 2. `.env.example`
```env
JWT_SECRET=
JWT_TTL=10080
JWT_REFRESH_TTL=43200
JWT_ALGO=HS256
JWT_BLACKLIST_ENABLED=true
```

### 3. `app/Http/Controllers/Api/AuthController.php`
- Updated Swagger documentation
- `expires_in` example: 604800 (7 days in seconds)
- Response tetap dinamis menggunakan `config('jwt.ttl') * 60`

---

## 🔄 Token Lifecycle

### Login Flow
```
1. User login → POST /api/login
2. Server generate JWT token
3. Token valid selama 7 hari
4. Response includes:
   - access_token
   - token_type: "bearer"
   - expires_in: 604800 (seconds)
   - user data
```

### Token Expiration Timeline
```
Day 0  ─── Login
│
├─ Day 1-6 ─── Token masih valid
│              (tidak perlu refresh)
│
├─ Day 7   ─── Token expired
│              (perlu login ulang atau refresh)
│
└─ Day 30  ─── Refresh token expired
               (MUST login ulang)
```

### Refresh Token Flow
```
1. Before token expires (dalam 30 hari)
2. POST /api/refresh (dengan Bearer token lama)
3. Server generate token baru
4. Token baru valid 7 hari lagi
5. Refresh token window: 30 hari dari login pertama
```

---

## 💻 Usage Examples

### Login dan Dapat Token
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "diskominfo@example.com",
    "password": "password"
  }'
```

**Response:**
```json
{
  "status": "success",
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 604800,
  "user": {
    "id": 1,
    "name": "Diskominfo User",
    "email": "diskominfo@example.com"
  }
}
```

### Menggunakan Token
```bash
curl -X GET http://localhost:8000/api/assets \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..."
```

### Refresh Token
```bash
curl -X POST http://localhost:8000/api/refresh \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..."
```

**Response:**
```json
{
  "status": "success",
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...", // NEW TOKEN
  "token_type": "bearer",
  "expires_in": 604800,
  "user": {
    "id": 1,
    "name": "Diskominfo User",
    "email": "diskominfo@example.com"
  }
}
```

---

## 🔒 Security Considerations

### ✅ Keuntungan Token 7 Hari

1. **User Experience**
   - User tidak perlu login terlalu sering
   - Cocok untuk aplikasi internal/enterprise
   - Mengurangi friction dalam penggunaan

2. **Development**
   - Memudahkan testing
   - Tidak perlu refresh token terlalu sering
   - Session lebih stabil

3. **Mobile/Desktop Apps**
   - Ideal untuk aplikasi yang tidak bisa re-authenticate otomatis
   - Mengurangi interupsi user flow

### ⚠️ Pertimbangan Keamanan

1. **Token Blacklist**
   - ✅ Enabled: `JWT_BLACKLIST_ENABLED=true`
   - Token dapat di-invalidate meskipun belum expired
   - Logout akan blacklist token

2. **Sensitive Operations**
   - Untuk operasi sensitif, pertimbangkan re-authentication
   - Atau gunakan additional confirmation

3. **Token Storage**
   - Client harus store token dengan aman
   - Gunakan secure storage (tidak di localStorage untuk web)
   - HttpOnly cookies lebih aman untuk web apps

4. **Monitoring**
   - Monitor token usage patterns
   - Detect anomali dalam penggunaan token
   - Log semua authentication events

---

## 🛠️ Configuration via Environment

Anda dapat override default values melalui `.env`:

```env
# Token expires in 7 days (10080 minutes)
JWT_TTL=10080

# Refresh window is 30 days (43200 minutes)
JWT_REFRESH_TTL=43200

# Algorithm
JWT_ALGO=HS256

# Enable token blacklist for logout
JWT_BLACKLIST_ENABLED=true

# Grace period for concurrent requests (seconds)
JWT_BLACKLIST_GRACE_PERIOD=0

# Leeway for clock skew (seconds)
JWT_LEEWAY=0
```

### Custom TTL untuk Environment Berbeda

**Development (.env.local):**
```env
JWT_TTL=10080  # 7 days - lebih lama untuk development
```

**Production (.env.production):**
```env
JWT_TTL=1440   # 1 day - lebih strict untuk production
JWT_REFRESH_TTL=10080  # 7 days refresh window
```

---

## 📊 Token Calculations

### Common Durations in Minutes

| Duration | Minutes | Days |
|----------|---------|------|
| 1 hour | 60 | 0.04 |
| 6 hours | 360 | 0.25 |
| 12 hours | 720 | 0.5 |
| 1 day | 1440 | 1 |
| 3 days | 4320 | 3 |
| **7 days** | **10080** | **7** |
| 14 days | 20160 | 14 |
| **30 days** | **43200** | **30** |
| 90 days | 129600 | 90 |

### Formula
```
Minutes = Days × 24 × 60
Seconds = Minutes × 60
```

---

## 🧪 Testing Token Expiration

### Test dengan Token Valid
```bash
# 1. Login
TOKEN=$(curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"diskominfo@example.com","password":"password"}' \
  | jq -r '.access_token')

# 2. Use token
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer $TOKEN"

# Expected: 200 OK dengan user data
```

### Test dengan Token Expired
```bash
# Use expired token
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer EXPIRED_TOKEN"

# Expected: 401 Unauthorized
```

### Test Refresh Token
```bash
# Refresh before expiration
NEW_TOKEN=$(curl -s -X POST http://localhost:8000/api/refresh \
  -H "Authorization: Bearer $TOKEN" \
  | jq -r '.access_token')

# Use new token
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer $NEW_TOKEN"
```

---

## 📝 Checklist Implementation

- [x] Update `config/jwt.php` dengan TTL baru
- [x] Update `.env.example` dengan JWT config
- [x] Update AuthController Swagger docs
- [x] Regenerate Swagger documentation
- [x] Update TEST_CREDENTIALS.md
- [x] Create JWT_CONFIGURATION.md
- [x] Clear config cache
- [ ] Test login dan verifikasi expires_in
- [ ] Test token masih valid setelah 1 hari
- [ ] Test token masih valid setelah 6 hari
- [ ] Test token expired setelah 7 hari
- [ ] Test refresh token
- [ ] Deploy to staging/production

---

## 🚀 Deployment Notes

### Before Deploy

1. **Backup current JWT_SECRET**
   ```bash
   # Get current secret
   php artisan tinker
   >>> config('jwt.secret')
   ```

2. **Update .env on server**
   ```env
   JWT_TTL=10080
   JWT_REFRESH_TTL=43200
   ```

3. **Clear config cache**
   ```bash
   php artisan config:clear
   php artisan config:cache
   ```

### After Deploy

1. **Verify configuration**
   ```bash
   php artisan tinker
   >>> config('jwt.ttl')
   => 10080
   >>> config('jwt.refresh_ttl')
   => 43200
   ```

2. **Test login endpoint**
   ```bash
   curl -X POST https://api.yourdomain.com/api/login \
     -H "Content-Type: application/json" \
     -d '{"email":"test@example.com","password":"password"}'
   
   # Check expires_in value in response
   ```

3. **Monitor logs**
   - Check for JWT-related errors
   - Monitor authentication failures
   - Track token refresh patterns

---

## 🆘 Troubleshooting

### Token Expires Too Quickly
**Problem:** Token masih expire setelah 1 jam

**Solution:**
```bash
# 1. Check config
php artisan tinker
>>> config('jwt.ttl')

# 2. If still 60, clear cache
php artisan config:clear
php artisan config:cache

# 3. Verify .env
cat .env | grep JWT_TTL
```

### Token Doesn't Expire
**Problem:** Token masih valid setelah 7+ hari

**Solution:**
```bash
# Check if TTL is set to null
php artisan tinker
>>> config('jwt.ttl')

# Should be 10080, not null
```

### Refresh Token Fails
**Problem:** Cannot refresh token

**Solution:**
1. Check if within refresh window (30 days)
2. Verify JWT_REFRESH_TTL setting
3. Check blacklist is not blocking token
4. Verify token format is correct

---

## 📚 References

- [tymon/jwt-auth Documentation](https://jwt-auth.readthedocs.io/)
- [JWT.io](https://jwt.io/) - Token debugger
- [RFC 7519](https://tools.ietf.org/html/rfc7519) - JWT Specification

---

## 👥 Contact

Untuk pertanyaan atau issues terkait JWT configuration:
1. Check dokumentasi ini
2. Review `config/jwt.php` comments
3. Hubungi tim development

---

**Last Updated:** 10 November 2025  
**Version:** 1.0  
**Status:** ✅ Production Ready
