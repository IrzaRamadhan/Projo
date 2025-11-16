<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AssetSdmSertifikat extends Model
{
    use HasFactory;

    protected $table = 'asset_sdm_sertifikats';

    protected $fillable = [
        'asset_sdm_id',
        'kompetensi_id',
        'nama',
        'lampiran',
    ];

    /**
     * Relasi ke asset SDM
     */
    public function assetSdm()
    {
        return $this->belongsTo(AssetSdm::class, 'asset_sdm_id');
    }

    /**
     * Relasi ke kompetensi (master data)
     */
    public function kompetensi()
    {
        return $this->belongsTo(Kompetensi::class, 'kompetensi_id');
    }

    /**
     * Accessor untuk URL lampiran
     */
    public function getLampiranUrlAttribute()
    {
        if ($this->lampiran) {
            return Storage::url($this->lampiran);
        }
        return null;
    }

    /**
     * Boot method untuk auto delete file saat record dihapus
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($sertifikat) {
            if ($sertifikat->lampiran && Storage::exists($sertifikat->lampiran)) {
                Storage::delete($sertifikat->lampiran);
            }
        });
    }
}
