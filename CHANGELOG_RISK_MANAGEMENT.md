# Changelog - Manajemen Risiko SPBE

## [1.1.0] - 2024-11-20

### ✨ Added
- Implementasi matriks risiko 5×5 standar ISO 31000
- API endpoint `/api/risk-matrix/{possibility}/{impact}` untuk real-time calculation
- View read-only matriks risiko untuk role non-diskominfo (`/risk-settings/matrix`)
- Model `RiskAssessment` untuk manajemen penilaian risiko terpisah
- Controller `RiskAssessmentController` dengan CRUD lengkap
- Views untuk risk assessments (index, create, show)
- Metode static di `RiskMatrixConfig`:
  - `getBesaranRisiko($possibility, $impact)` - Ambil nilai dari matriks
  - `getRiskCategory($besaran)` - Tentukan kategori berdasarkan besaran
  - `getColorCode($besaran)` - Dapatkan kode warna untuk visualisasi
  - `getMatrixGrid()` - Generate matriks lengkap dalam format array

### 🔄 Changed
- **BREAKING:** Perhitungan besaran risiko sekarang menggunakan matriks standar, bukan perkalian sederhana
  - Lama: `Besaran = Kemungkinan × Dampak`
  - Baru: `Besaran = Nilai dari matriks 5×5`
- **BREAKING:** Kategori risiko berubah dari 4 menjadi 5 level:
  - Lama: Rendah (1-6), Sedang (7-12), Tinggi (13-20), Sangat Tinggi (21-25)
  - Baru: Sangat Rendah (1-5), Rendah (6-10), Sedang (11-15), Tinggi (16-20), Sangat Tinggi (21-25)
- Update deskripsi level kemungkinan dan dampak lebih spesifik
- Update warna kategori risiko:
  - Sangat Rendah: Biru (#93c5fd)
  - Rendah: Hijau (#86efac)
  - Sedang: Kuning (#fde047)
  - Tinggi: Jingga (#fdba74)
  - Sangat Tinggi: Merah (#f87171)
- `RiskManagementSeeder` sekarang menggunakan matriks standar
- Form penilaian risiko menggunakan async API untuk kalkulasi real-time
- Badge kategori risiko di `RiskAssessment` model menggunakan matriks baru

### 📝 Documentation
- Update `RISK_MANAGEMENT_DOCUMENTATION.md` ke versi 1.1.0
- Tambah section "Breaking Changes" dengan migration path
- Update semua contoh perhitungan menggunakan matriks baru
- Tambah dokumentasi API endpoint
- Update test cases dengan nilai matriks yang benar

### 🐛 Fixed
- Route `asset.show` di views risk assessment diganti ke `asset-barang.show`
- Konsistensi penggunaan matriks di semua komponen

### 🔒 Security
- Validasi input level possibility dan impact (1-5)
- API endpoint risk matrix menggunakan type casting untuk keamanan

---

## [1.0.0] - 2024-10-XX

### ✨ Initial Release
- Implementasi fitur Manajemen Risiko SPBE sesuai PermenPANRB No. 5/2020
- Database migrations (3 tabel: risk_settings, risk_matrix_configs, asset_risks)
- Models dengan relasi lengkap
- RiskCalculationService untuk kalkulasi otomatis
- Controllers untuk CRUD konfigurasi (diskominfo) dan penilaian risiko (admin dinas)
- Views untuk konfigurasi risiko dan matriks
- Form partial untuk penilaian risiko pada asset
- Routes dengan middleware role-based
- Inisialisasi data default
- Real-time calculation dengan Alpine.js
- Dokumentasi lengkap

---

## Migration Guide 1.0.0 → 1.1.0

### Untuk Project yang Sudah Running:

1. **Backup Database**
   ```bash
   # Backup database Anda terlebih dahulu
   ```

2. **Pull Latest Code**
   ```bash
   git pull origin main
   ```

3. **Re-seed Risk Matrix**
   ```bash
   php artisan db:seed --class=RiskManagementSeeder
   ```
   
   Atau akses: `/diskominfo/risk-settings/initialize`

4. **Clear Cache**
   ```bash
   php artisan cache:clear
   php artisan view:clear
   ```

5. **Test Calculation**
   - Login sebagai admin dinas
   - Buat/edit aset dengan penilaian risiko
   - Verifikasi besaran risiko sesuai matriks baru
   - Contoh: Kemungkinan 3 × Dampak 4 = 17 (bukan 12)

### Kompatibilitas Data Existing:

✅ **Data yang sudah ada tetap kompatibel:**
- Struktur tabel tidak berubah
- Besaran risiko existing masih valid (range 1-25)
- Hanya metode kalkulasi yang diupdate

⚠️ **Perlu diperhatikan:**
- Kategori risiko existing mungkin berubah karena range baru
- Contoh: Besaran 10 dulunya "Tinggi", sekarang "Rendah"
- Review ulang penilaian risiko jika diperlukan

---

## Upcoming Features

- [ ] Export laporan risiko ke PDF/Excel
- [ ] Dashboard analitik risiko
- [ ] Notifikasi email untuk risiko tinggi
- [ ] History tracking perubahan penilaian risiko
- [ ] Risk heat map visualization
- [ ] Integration dengan sistem monitoring

