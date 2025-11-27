<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelDampakRisiko extends Model
{
    use HasFactory;

    protected $table = 'level_dampak_risiko';

    protected $fillable = [
        'nama',
        'deskripsi',
        'nilai',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function risikoMatrices()
    {
        return $this->hasMany(RisikoMatrix::class, 'level_dampak_id');
    }

    public function risikoPenilaians()
    {
        return $this->hasMany(RisikoPenilaian::class, 'level_dampak_id');
    }
}
