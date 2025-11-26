<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Milon\Barcode\Facades\DNS2DFacade;

class Asset extends Model
{
    protected $fillable = [
        'parent_id',
        'kode_bmd',
        'nomor_seri',
        'nama_asset',
        'kategori',
        'jenis_asset',
        'lokasi_id',
        'unit_kerja_id',
        'penanggung_jawab_id',
        'tanggal_pemeliharaan',
        'tanggal_pemeliharaan_selesai',
        'periode_pemeliharaan',
        'harga_pemeliharaan',
        'keterangan_pemeliharaan',
        'bukti_pemeliharaan',
        'is_scheduled_maintenance',
        'notifikasi_pemeliharaan_terkirim',
        'status',
        // Verifikasi aset - untuk asset baru
        'status_verifikasi',
        'verifikator_id',
        'tanggal_verifikasi',
        'catatan_verifikasi',
        // Kolom siklus hidup
        'fase_siklus_hidup',
        'dapat_digunakan',
        // Kolom penghentian (decommission)
        'pengusul_penghentian_id',
        'tanggal_usulan_penghentian',
        'alasan_penghentian',
        'status_penghentian', // diusulkan, ditolak, disetujui
        'verifikator_penghentian_id',
        'tanggal_verifikasi_penghentian',
        'catatan_verifikasi_penghentian',
        // Kolom pembuangan (disposal)
        'pengusul_pembuangan_id',
        'tanggal_usulan_pembuangan',
        'alasan_pembuangan',
        'metode_pembuangan',
        'status_pembuangan', // diusulkan, ditolak, disetujui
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
        'tanggal_pemeliharaan_selesai' => 'datetime',
        'nilai_perolehan' => 'integer',
        'harga_pemeliharaan' => 'decimal:2',
        'is_scheduled_maintenance' => 'boolean',
        'notifikasi_pemeliharaan_terkirim' => 'datetime',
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

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    /**
     * Get dinas through unit kerja relationship
     */
    public function dinas(): BelongsTo
    {
        return $this->belongsTo(Dinas::class, 'unit_kerja_id')
            ->join('unit_kerja', 'dinas.id', '=', 'unit_kerja.dinas_id')
            ->where('unit_kerja.id', $this->unit_kerja_id);
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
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

    public function assetBarang()
    {
        return $this->hasOne(AssetBarang::class);
    }

    public function assetSdm()
    {
        return $this->hasOne(AssetSdm::class);
    }

    /**
     * Parent asset relationship
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'parent_id');
    }

    /**
     * Children assets relationship
     */
    public function children()
    {
        return $this->hasMany(Asset::class, 'parent_id');
    }

    /**
     * Get all descendants recursively
     */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    /**
     * Check if asset is in operation phase (aktif)
     */
    public function isInOperation(): bool
    {
        return $this->status === 'aktif';
    }

    /**
     * Check if asset is in maintenance
     */
    public function isInMaintenance(): bool
    {
        return $this->status === 'pemeliharaan';
    }

    /**
     * Check if asset is decommissioned (non-aktif)
     */
    public function isDecommissioned(): bool
    {
        return $this->status === 'non-aktif';
    }

    /**
     * Check if asset is disposed (dihapus)
     */
    public function isDisposed(): bool
    {
        return $this->status === 'dihapus';
    }

    /**
     * Check if asset can be moved to maintenance
     * Hanya asset dengan status aktif yang bisa maintenance
     */
    public function canMoveToMaintenance(): bool
    {
        return $this->status === 'aktif';
    }

    /**
     * Check if asset can be proposed for decommission
     * Bisa dari status aktif saja (tidak perlu dari maintenance)
     */
    public function canProposeDecommission(): bool
    {
        return $this->status === 'aktif' && is_null($this->status_penghentian);
    }

    /**
     * Check if asset can be proposed for disposal
     * Hanya bisa dari status non-aktif (setelah decommission disetujui)
     */
    public function canProposeDisposal(): bool
    {
        return $this->status === 'non-aktif' && 
               $this->status_penghentian === 'disetujui' &&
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

    /**
     * Check if asset has children
     */
    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }

    /**
     * Check if asset is a child of another asset
     */
    public function isChild(): bool
    {
        return !is_null($this->parent_id);
    }

    /**
     * Check if maintenance is due (scheduled)
     */
    public function isMaintenanceDue(): bool
    {
        if (!$this->tanggal_pemeliharaan || !$this->periode_pemeliharaan) {
            return false;
        }

        return now()->greaterThanOrEqualTo($this->tanggal_pemeliharaan);
    }

    /**
     * Calculate next scheduled maintenance date
     */
    public function calculateNextMaintenanceDate(): ?\Carbon\Carbon
    {
        if (!$this->periode_pemeliharaan) {
            return null;
        }

        $lastMaintenance = $this->tanggal_pemeliharaan_selesai ?? $this->tanggal_pemeliharaan ?? now();
        return $lastMaintenance->copy()->addMonths((int)$this->periode_pemeliharaan);
    }

}
