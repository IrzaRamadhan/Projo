#!/bin/bash

# Script untuk memperbaiki semua referensi field lama
# Mengganti role->name menjadi role->nama dan menghapus field yang sudah tidak ada

echo "=== Memperbaiki Field Names ==="

# 1. Fix role->name menjadi role->nama di semua file PHP dan Blade
echo "1. Fixing role->name to role->nama..."
find app resources -type f \( -name "*.php" -o -name "*.blade.php" \) -exec sed -i '' 's/->role->name/->role->nama/g' {} +

# 2. Fix role?->name menjadi role?->nama
echo "2. Fixing role?->name to role?->nama..."
find app resources -type f \( -name "*.php" -o -name "*.blade.php" \) -exec sed -i '' 's/role?->name/role?->nama/g' {} +

# 3. Comment out atau hapus referensi dinas_id di controllers (kecuali di model Dinas sendiri)
echo "3. Finding dinas_id references..."
echo "Note: dinas_id sudah dihapus, gunakan unit_kerja_id sebagai gantinya"

# 4. Comment out referensi created_by dan updated_by
echo "4. Finding created_by and updated_by references..."
echo "Note: created_by dan updated_by sudah dihapus dari migration"

# 5. Comment out referensi avatar
echo "5. Fixing avatar references..."
# Avatar sudah dihapus, tapi biarkan di view dengan fallback

echo ""
echo "=== Selesai ==="
echo "PERHATIAN: Beberapa perubahan memerlukan review manual:"
echo "- dinas_id: Gunakan unit_kerja_id sebagai gantinya"  
echo "- created_by/updated_by: Hapus atau gunakan audit log"
echo "- avatar: Field sudah dihapus, tampilkan fallback saja"
