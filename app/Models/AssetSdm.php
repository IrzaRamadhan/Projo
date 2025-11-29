<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetSdm extends Model
{
    use HasFactory;

    protected $table = 'asset_sdm';

    protected $fillable = [
        'asset_id',
        'nip',
        'jabatan_id',
        'catatan',
    ];

    /**
     * Relasi ke Jabatan
     */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    /**
     * Relasi ke Asset
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function sertifikat()
    {
        return $this->hasMany(AssetSdmSertifikat::class, 'asset_sdm_id');
    }
}
