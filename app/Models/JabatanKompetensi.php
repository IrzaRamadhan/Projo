<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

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


    /**
     * Hitung poin kompetensi:
     * core = +1
     * supportive = +0.5
     * irrelevant = 0
     */
    public function getKompetensiPoints()
    {
        $poin = 0;

        foreach ($this->sertifikats as $sertifikat) {
            // cek apakah kompetensi sertifikat relevan
            $map = DB::table('jabatan_kompetensis')
                ->where('jabatan_id', $this->jabatan_id)
                ->where('kompetensi_id', $sertifikat->kompetensi_id)
                ->first();

            if (!$map) {
                continue; // tidak relevan
            }

            // core = 1, supportive = 0.5
            $poin += $map->is_core ? 1 : 0.5;
        }

        return $poin;
    }

    /**
     * Hitung likelihood berdasarkan poin kompetensi
     */
    public function getLikelihoodAttribute()
    {
        $poin = $this->getKompetensiPoints();

        if ($poin >= 3.5) return 1; // sangat rendah
        if ($poin >= 2.5) return 2;
        if ($poin >= 1.5) return 3;
        if ($poin >= 0.5) return 4;
        return 5; // sangat tinggi
    }
}
