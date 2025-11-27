<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RisikoPemangkuKebijakan extends Model
{
    use HasFactory;

    protected $table = 'risiko_pemangku_kebijakan';

    protected $fillable = [
        'nama',
        'jabatan',
        'unit_organisasi',
        'peran',
        'email',
        'telepon',
        'tanggung_jawab',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
