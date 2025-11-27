<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriRisiko extends Model
{
    use HasFactory;

    protected $table = 'kategori_risiko';

    protected $fillable = [
        'nama',
        'deskripsi',
        'selera_positif',
        'selera_negatif',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function risikoPenilaians()
    {
        return $this->hasMany(RisikoPenilaian::class, 'kategori_risiko_id');
    }
}
