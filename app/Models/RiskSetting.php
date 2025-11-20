<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RiskSetting extends Model
{
    protected $fillable = [
        'name',
        'type',
        'value',
        'description',
        'sasaran_spbe_text',
        'struktur_pelaksana_text',
        'order_index',
        'selera_risiko_min',
        'is_active',
    ];

    protected $casts = [
        'value' => 'integer',
        'order_index' => 'integer',
        'selera_risiko_min' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Konstanta untuk tipe risk setting
     */
    const TYPE_KATEGORI_RISIKO = 'kategori_risiko';
    const TYPE_AREA_DAMPAK = 'area_dampak';
    const TYPE_LEVEL_POSSIBILITY = 'level_possibility';
    const TYPE_LEVEL_IMPACT = 'level_impact';

    /**
     * Scope untuk filter berdasarkan tipe
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type)->where('is_active', true)->orderBy('order_index');
    }

    /**
     * Scope untuk kategori risiko
     */
    public function scopeKategoriRisiko($query)
    {
        return $query->ofType(self::TYPE_KATEGORI_RISIKO);
    }

    /**
     * Scope untuk area dampak
     */
    public function scopeAreaDampak($query)
    {
        return $query->ofType(self::TYPE_AREA_DAMPAK);
    }

    /**
     * Scope untuk level possibility
     */
    public function scopeLevelPossibility($query)
    {
        return $query->ofType(self::TYPE_LEVEL_POSSIBILITY);
    }

    /**
     * Scope untuk level impact
     */
    public function scopeLevelImpact($query)
    {
        return $query->ofType(self::TYPE_LEVEL_IMPACT);
    }

    /**
     * Relasi ke asset risks sebagai kategori
     */
    public function assetRisksAsKategori(): HasMany
    {
        return $this->hasMany(AssetRisk::class, 'risk_setting_kategori_id');
    }

    /**
     * Relasi ke asset risks sebagai area dampak
     */
    public function assetRisksAsAreaDampak(): HasMany
    {
        return $this->hasMany(AssetRisk::class, 'risk_setting_area_dampak_id');
    }

    /**
     * Helper untuk mendapatkan label berdasarkan value
     */
    public function getLevelLabel(): ?string
    {
        if (in_array($this->type, [self::TYPE_LEVEL_POSSIBILITY, self::TYPE_LEVEL_IMPACT])) {
            return match($this->value) {
                1 => 'Sangat Rendah',
                2 => 'Rendah',
                3 => 'Sedang',
                4 => 'Tinggi',
                5 => 'Sangat Tinggi',
                default => null,
            };
        }
        return null;
    }
}
