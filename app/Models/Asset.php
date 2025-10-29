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
        'nama_aset',
        'kategori',
        'sub_kategori_id',
        'lokasi_id',
        'penanggungjawab',
        'dinas_id',
        'vendor_id',
        'tanggal_perolehan',
        'tanggal_pemeliharaan',
        'periode_pemeliharaan',
        'nilai_perolehan',
        'kondisi',
        'status',
        'lampiran_file',
        'lampiran_link',
        'keterangan',
        'status_verifikasi',
        'verifikator_id',
        'tanggal_verifikasi',
        'catatan_verifikasi',
        // Lifecycle fields
        'lifecycle_phase',
        'is_useable',
        'decommission_proposer_id',
        'decommission_proposed_at',
        'decommission_reason',
        'decommission_status',
        'disposal_proposer_id',
        'disposal_proposed_at',
        'disposal_reason',
        'disposal_method',
        'disposal_status',
        'disposed_at',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'tanggal_pemeliharaan' => 'date',
        'nilai_perolehan' => 'integer',
        'tanggal_verifikasi' => 'datetime',
        'is_useable' => 'boolean',
        'decommission_proposed_at' => 'datetime',
        'disposal_proposed_at' => 'datetime',
        'disposed_at' => 'datetime',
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

    public function subKategori(): BelongsTo
    {
        return $this->belongsTo(SubKategori::class);
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggungjawab');
    }

    public function dinas(): BelongsTo
    {
        return $this->belongsTo(Dinas::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    public function decommissionProposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decommission_proposer_id');
    }

    public function disposalProposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disposal_proposer_id');
    }

    public function lifecycleLogs()
    {
        return $this->hasMany(AssetLifecycleLog::class);
    }

    /**
     * Check if asset is in operation phase
     */
    public function isInOperation(): bool
    {
        return $this->lifecycle_phase === 'operation';
    }

    /**
     * Check if asset is in maintenance
     */
    public function isInMaintenance(): bool
    {
        return $this->lifecycle_phase === 'maintenance';
    }

    /**
     * Check if asset is decommissioned
     */
    public function isDecommissioned(): bool
    {
        return $this->lifecycle_phase === 'decommission';
    }

    /**
     * Check if asset is disposed
     */
    public function isDisposed(): bool
    {
        return $this->lifecycle_phase === 'disposed';
    }

    /**
     * Check if asset can be moved to maintenance
     */
    public function canMoveToMaintenance(): bool
    {
        return $this->lifecycle_phase === 'operation';
    }

    /**
     * Check if asset can be proposed for decommission
     */
    public function canProposeDecommission(): bool
    {
        return in_array($this->lifecycle_phase, ['operation', 'maintenance']);
    }

    /**
     * Check if asset can be proposed for disposal
     */
    public function canProposeDisposal(): bool
    {
        return $this->lifecycle_phase === 'decommission' && 
               $this->decommission_status === 'verified';
    }
}
