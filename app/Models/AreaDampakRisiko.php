<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AreaDampakRisiko extends Model
{
    use HasFactory;

    protected $table = 'area_dampak_risiko';

    protected $fillable = [
        'nama',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function risikoPenilaians()
    {
        return $this->hasMany(RisikoPenilaian::class, 'area_dampak_id');
    }
}
