<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetSdm extends Model
{
    use HasFactory;

    protected $table = 'asset_sdm';

    protected $fillable = [
        'asset_id',
        'nip',
        'jabatan',
        'catatan',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
}
