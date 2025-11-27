<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelKemungkinanRisiko extends Model
{
    use HasFactory;

    protected $table = 'level_kemungkinan_risiko';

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
        return $this->hasMany(RisikoMatrix::class, 'level_kemungkinan_id');
    }

    public function risikoPenilaians()
    {
        return $this->hasMany(RisikoPenilaian::class, 'level_kemungkinan_id');
    }
}
