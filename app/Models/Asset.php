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
        // Verifikasi aset
        'status_verifikasi',
        'verifikator_id',
        'tanggal_verifikasi',
        'catatan_verifikasi',
        // Kolom siklus hidup
        'fase_siklus_hidup',
        'dapat_digunakan',
        // Kolom penghentian
        'pengusul_penghentian_id',
        'tanggal_usulan_penghentian',
        'alasan_penghentian',
        'status_penghentian',
        'verifikator_penghentian_id',
        'tanggal_verifikasi_penghentian',
        'catatan_verifikasi_penghentian',
        // Kolom pembuangan
        'pengusul_pembuangan_id',
        'tanggal_usulan_pembuangan',
        'alasan_pembuangan',
        'metode_pembuangan',
        'status_pembuangan',
        'verifikator_pembuangan_id',
        'tanggal_verifikasi_pembuangan',
        'catatan_verifikasi_pembuangan',
        'tanggal_pembuangan',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'tanggal_pemeliharaan' => 'date',
        'nilai_perolehan' => 'integer',
        'tanggal_verifikasi' => 'datetime',
        'dapat_digunakan' => 'boolean',
        'tanggal_usulan_penghentian' => 'datetime',
        'tanggal_verifikasi_penghentian' => 'datetime',
        'tanggal_usulan_pembuangan' => 'datetime',
        'tanggal_verifikasi_pembuangan' => 'datetime',
        'tanggal_pembuangan' => 'datetime',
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

    public function pengusulPenghentian(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengusul_penghentian_id');
    }

    public function verifikatorPenghentian(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_penghentian_id');
    }

    public function pengusulPembuangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengusul_pembuangan_id');
    }

    public function verifikatorPembuangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_pembuangan_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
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
        return $this->fase_siklus_hidup === 'operasional';
    }

    /**
     * Check if asset is in maintenance
     */
    public function isInMaintenance(): bool
    {
        return $this->fase_siklus_hidup === 'pemeliharaan';
    }

    /**
     * Check if asset is decommissioned
     */
    public function isDecommissioned(): bool
    {
        return $this->fase_siklus_hidup === 'penghentian';
    }

    /**
     * Check if asset is disposed
     */
    public function isDisposed(): bool
    {
        return $this->fase_siklus_hidup === 'dibuang';
    }

    /**
     * Check if asset can be moved to maintenance
     */
    public function canMoveToMaintenance(): bool
    {
        return $this->fase_siklus_hidup === 'operasional';
    }

    /**
     * Check if asset can be proposed for decommission
     */
    public function canProposeDecommission(): bool
    {
        return in_array($this->fase_siklus_hidup, ['operasional', 'pemeliharaan']) &&
               is_null($this->status_penghentian);
    }

    /**
     * Check if asset can be proposed for disposal
     */
    public function canProposeDisposal(): bool
    {
        return $this->fase_siklus_hidup === 'penghentian' && 
               in_array($this->status_penghentian, ['diverifikasi', 'otomatis_diverifikasi']) &&
               is_null($this->status_pembuangan);
    }

    /**
     * Check if user is from Diskominfo
     */
    public function isUserFromDiskominfo(User $user): bool
    {
        return $user->dinas && strtolower($user->dinas->nama) === 'diskominfo';
    }

    /**
     * Check if decommission needs verification
     */
    public function decommissionNeedsVerification(): bool
    {
        return $this->status_penghentian === 'diusulkan';
    }

    /**
     * Check if disposal needs verification
     */
    public function disposalNeedsVerification(): bool
    {
        return $this->status_pembuangan === 'diusulkan';
    }

}
