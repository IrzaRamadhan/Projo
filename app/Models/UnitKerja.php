<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory;

    protected $table = 'unit_kerja';

    protected $fillable = [
        'nama',
        'name',
        'code',
        'dinas_id',
        'description',
    ];

    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }

    public function assetSdms()
    {
        return $this->hasMany(AssetSdm::class, 'unit_kerja_id');
    }
}
