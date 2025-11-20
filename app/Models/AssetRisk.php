<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetRisk extends Model
{
    protected $fillable = [
        'asset_id',
        'jenis_risiko',
        'kejadian',
        'penyebab',
        'dampak',
        'risk_setting_kategori_id',
        'risk_setting_area_dampak_id',
        'level_kemungkinan',
        'level_dampak',
        'besaran_risiko',
        'keputusan_penanganan',
        'prioritas',
        'rencana_penanganan',
        'target_penanganan',
        'status_penanganan',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'level_kemungkinan' => 'integer',
        'level_dampak' => 'integer',
        'besaran_risiko' => 'integer',
        'prioritas' => 'integer',
        'target_penanganan' => 'date',
    ];

    /**
     * Konstanta jenis risiko
     */
    const JENIS_POSITIF = 'positif';
    const JENIS_NEGATIF = 'negatif';

    /**
     * Konstanta keputusan penanganan
     */
    const KEPUTUSAN_YA = 'ya';
    const KEPUTUSAN_TIDAK = 'tidak';

    /**
     * Konstanta status penanganan
     */
    const STATUS_BELUM_DITANGANI = 'belum_ditangani';
    const STATUS_DALAM_PROSES = 'dalam_proses';
    const STATUS_SELESAI = 'selesai';

    /**
     * Relasi ke Asset
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * Relasi ke RiskSetting (Kategori)
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(RiskSetting::class, 'risk_setting_kategori_id');
    }

    /**
     * Relasi ke RiskSetting (Area Dampak)
     */
    public function areaDampak(): BelongsTo
    {
        return $this->belongsTo(RiskSetting::class, 'risk_setting_area_dampak_id');
    }

    /**
     * Relasi ke User (Created By)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User (Updated By)
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope untuk filter berdasarkan jenis risiko
     */
    public function scopeOfJenis($query, string $jenis)
    {
        return $query->where('jenis_risiko', $jenis);
    }

    /**
     * Scope untuk risiko yang perlu ditangani
     */
    public function scopePerluDitangani($query)
    {
        return $query->where('keputusan_penanganan', self::KEPUTUSAN_YA);
    }

    /**
     * Scope untuk risiko yang belum ditangani
     */
    public function scopeBelumDitangani($query)
    {
        return $query->where('status_penanganan', self::STATUS_BELUM_DITANGANI);
    }

    /**
     * Scope untuk sorting berdasarkan prioritas dan besaran risiko
     */
    public function scopeOrderByPriority($query)
    {
        return $query->orderBy('prioritas', 'desc')
            ->orderBy('besaran_risiko', 'desc');
    }

    /**
     * Accessor untuk mendapatkan kategori risiko berdasarkan besaran
     */
    public function getRiskCategoryAttribute(): string
    {
        return RiskMatrixConfig::getRiskCategory($this->besaran_risiko);
    }

    /**
     * Accessor untuk mendapatkan warna risiko
     */
    public function getRiskColorAttribute(): string
    {
        return RiskMatrixConfig::getColorCode($this->besaran_risiko);
    }

    /**
     * Accessor untuk mendapatkan label jenis risiko
     */
    public function getJenisRisikoLabelAttribute(): string
    {
        return match($this->jenis_risiko) {
            self::JENIS_POSITIF => 'Risiko Positif (Peluang)',
            self::JENIS_NEGATIF => 'Risiko Negatif (Ancaman)',
            default => 'Tidak Terdefinisi',
        };
    }

    /**
     * Accessor untuk mendapatkan label keputusan penanganan
     */
    public function getKeputusanPenangananLabelAttribute(): string
    {
        return match($this->keputusan_penanganan) {
            self::KEPUTUSAN_YA => 'Perlu Ditangani',
            self::KEPUTUSAN_TIDAK => 'Tidak Perlu Ditangani',
            default => 'Tidak Terdefinisi',
        };
    }

    /**
     * Accessor untuk mendapatkan label status penanganan
     */
    public function getStatusPenangananLabelAttribute(): string
    {
        return match($this->status_penanganan) {
            self::STATUS_BELUM_DITANGANI => 'Belum Ditangani',
            self::STATUS_DALAM_PROSES => 'Dalam Proses',
            self::STATUS_SELESAI => 'Selesai',
            default => 'Tidak Terdefinisi',
        };
    }
}
