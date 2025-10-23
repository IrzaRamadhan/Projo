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
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'tanggal_pemeliharaan' => 'date',
        'nilai_perolehan' => 'integer',
        'tanggal_verifikasi' => 'datetime',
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
}
