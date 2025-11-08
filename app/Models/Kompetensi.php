<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kompetensi extends Model
{
    use HasFactory;

    protected $table = 'kompetensis';

    protected $fillable = [
        'asset_sdm_id',
        'nama',
    ];

    public function assetSdm()
    {
        return $this->belongsTo(AssetSdm::class, 'asset_sdm_id');
    }

    public function sertifs()
    {
        return $this->hasMany(Sertif::class, 'kompetensi_id');
    }
}
