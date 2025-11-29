<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $table = 'jabatan';

    protected $fillable = [
        'nama',
    ];

    /**
     * Relasi many-to-many ke Kompetensi melalui jabatan_kompetensi
     */
    public function kompetensi(): BelongsToMany
    {
        return $this->belongsToMany(Kompetensi::class, 'jabatan_kompetensi', 'jabatan_id', 'kompetensi_id')
            ->withPivot('is_core')
            ->withTimestamps();
    }

    /**
     * Relasi ke pivot table JabatanKompetensi
     */
    public function jabatanKompetensi(): HasMany
    {
        return $this->hasMany(JabatanKompetensi::class, 'jabatan_id');
    }

    /**
     * Kompetensi inti saja
     */
    public function kompetensiInti(): BelongsToMany
    {
        return $this->kompetensis()->wherePivot('is_core', 1);
    }

    /**
     * Kompetensi pendukung saja
     */
    public function kompetensiPendukung(): BelongsToMany
    {
        return $this->kompetensis()->wherePivot('is_core', 0);
    }
}
