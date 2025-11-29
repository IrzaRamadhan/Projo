<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetSdmSertif extends Model
{
    protected $table = 'asset_sdm_sertif';

    protected $fillable = [
        'asset_sdm_id',
        'kompetensi_id',
        'nama',
        'lampiran',
    ];

    /**
     * Relasi ke AssetSdm
     */
    public function assetSdm(): BelongsTo
    {
        return $this->belongsTo(AssetSdm::class, 'asset_sdm_id');
    }

    /**
     * Relasi ke Kompetensi
     */
    public function kompetensi(): BelongsTo
    {
        return $this->belongsTo(Kompetensi::class, 'kompetensi_id');
    }
}
