<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JabatanKompetensi extends Model
{
    protected $table = 'jabatan_kompetensi';

    protected $fillable = [
        'jabatan_id',
        'kompetensi_id',
        'is_core',
    ];

    protected $casts = [
        'is_core' => 'boolean',
    ];

    /**
     * Relasi ke Jabatan
     */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    /**
     * Relasi ke Kompetensi
     */
    public function kompetensi(): BelongsTo
    {
        return $this->belongsTo(Kompetensi::class, 'kompetensi_id');
    }

    /**
     * Scope untuk kompetensi inti
     */
    public function scopeCore($query)
    {
        return $query->where('is_core', 1);
    }

    /**
     * Scope untuk kompetensi pendukung
     */
    public function scopePendukung($query)
    {
        return $query->where('is_core', 0);
    }
}
