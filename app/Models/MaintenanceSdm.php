<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceSdm extends Model
{
    use HasFactory;

    protected $table = 'maintenance_sdm';

    protected $fillable = [
        'asset_id',
        'kompetensi_id',
        'nama',
        'lampiran',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function kompetensi()
    {
        return $this->belongsTo(Kompetensi::class, 'kompetensi_id');
    }
}
