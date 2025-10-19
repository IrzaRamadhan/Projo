<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Milon\Barcode\Facades\DNS1DFacade;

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
        'nilai_perolehan',
        'kondisi',
        'status',
        'lampiran_file',
        'lampiran_link',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'nilai_perolehan' => 'integer',
    ];

    /**
     * Generate barcode from asset ID
     * 
     * @param string $type Barcode type (C128, C39, EAN13, etc.)
     * @param int $width Width of barcode (default 2)
     * @param int $height Height of barcode (default 50)
     * @return string HTML barcode image
     */
    public function generateBarcode($type = 'C128', $width = 2, $height = 50)
    {
        return DNS1DFacade::getBarcodeSVG((string) $this->id, $type, $width, $height);
    }

    /**
     * Get barcode number (formatted ID)
     * 
     * @return string
     */
    public function getBarcodeNumberAttribute()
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
}
