<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetSdm extends Model
{
    use HasFactory;

    protected $table = 'asset_sdms';

    protected $fillable = [
        'asset_id',
        'unit_kerja_id',
        'nip',
        'jabatan',
        'sdm_parent_id',
        'catatan',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function kompetensis()
    {
        return $this->hasMany(Kompetensi::class, 'asset_sdm_id');
    }
}
