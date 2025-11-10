<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model untuk Riwayat Pemeliharaan Asset
 * F2.2 Pencatatan riwayat pemeliharaan (jadwal, realisasi, vendor, biaya, catatan teknis)
 */
class AssetMaintenanceLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'asset_id',
        'tanggal_jadwal',
        'tanggal_realisasi',
        'vendor_id',
        'biaya',
        'catatan_teknis',
        'jenis_pemeliharaan',
        'bukti',
        'teknisi',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_jadwal' => 'date',
        'tanggal_realisasi' => 'date',
        'biaya' => 'decimal:2',
    ];

    /**
     * Relasi ke Asset
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Relasi ke Vendor
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Relasi ke User (Created By)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User (Updated By)
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
