<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Milon\Barcode\Facades\DNS2DFacade;

class Asset extends Model
{
    protected $fillable = [
        'kode_bmd',
        'nomor_seri',
        'nama_asset',
        'unit_kerja_id',
        'penanggung_jawab',
        'kategori',
        'jenis',
        'tanggal_pemeliharaan',
        'periode_pemeliharaan',
        'status',
    ];

    protected $casts = [
        'tanggal_pemeliharaan' => 'datetime',
        // 'periode_pemeliharaan' => 'datetime',
    ];

    /**
     * Generate QR Code from asset data
     * 
     * @param int $size Size of QR code (default 5)
     * @return string SVG QR code image
     */
    public function generateQRCode($size = 5)
    {
        // QR code contains only asset ID for simplicity
        return DNS2DFacade::getBarcodeSVG((string) $this->id, 'QRCODE', $size, $size);
    }

    /**
     * Get QR code number (formatted ID)
     * 
     * @return string
     */
    public function getQRCodeNumberAttribute()
    {
        return str_pad($this->id, 8, '0', STR_PAD_LEFT);
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    // public function penanggungJawab(): BelongsTo
    // {
    //     return $this->belongsTo(User::class, 'penanggung_jawab_id');
    // }

    public function assetBarang()
    {
        return $this->hasOne(AssetBarang::class, 'asset_id');
    }

    public function assetSdm()
    {
        return $this->hasOne(AssetSdm::class, 'asset_id');
    }

    public function maintenanceBarangs()
    {
        return $this->hasMany(MaintenanceBarang::class, 'asset_id');
    }

    public function decommissions()
    {
        return $this->hasMany(Decommission::class, 'asset_id');
    }

    public function disposals()
    {
        return $this->hasMany(Disposal::class, 'asset_id');
    }

    public function maintenanceSdms()
    {
        return $this->hasMany(MaintenanceSdm::class, 'asset_id');
    }

    public function risikoPenilaians()
    {
        return $this->hasMany(RisikoPenilaian::class, 'asset_id');
    }
}
