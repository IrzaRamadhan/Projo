<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskStakeholder extends Model
{
    protected $fillable = [
        'nama',
        'jabatan',
        'unit_organisasi',
        'peran',
        'email',
        'telepon',
        'tanggung_jawab',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Peran yang tersedia untuk stakeholder
     */
    const PERAN_PEMILIK_RISIKO = 'pemilik_risiko';
    const PERAN_KOORDINATOR = 'koordinator';
    const PERAN_PELAKSANA = 'pelaksana';
    const PERAN_PENGAWAS = 'pengawas';
    const PERAN_KONSULTAN = 'konsultan';

    /**
     * Get all available roles
     */
    public static function getPeranOptions(): array
    {
        return [
            self::PERAN_PEMILIK_RISIKO => 'Pemilik Risiko',
            self::PERAN_KOORDINATOR => 'Koordinator',
            self::PERAN_PELAKSANA => 'Pelaksana',
            self::PERAN_PENGAWAS => 'Pengawas',
            self::PERAN_KONSULTAN => 'Konsultan',
        ];
    }

    /**
     * Relasi ke user yang membuat
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke user yang mengupdate
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope untuk stakeholder aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope berdasarkan peran
     */
    public function scopeByPeran($query, string $peran)
    {
        return $query->where('peran', $peran);
    }
}
