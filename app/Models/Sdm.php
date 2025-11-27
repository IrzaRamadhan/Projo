<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Sdm extends Model
{
    protected $table = 'sdm';
    protected $primaryKey = 'sdm_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'sdm_id',
        'nama_sdm',
        'nip',
        'jabatan',
        'unit_kerja',
        // 'dinas_id', // TODO: Field removed from migration
        'status_kepegawaian',
        'tingkat_pendidikan',
        'kompetensi',
        'sertifikasi',
        'pengalaman_kerja',
        'peran_sistem',
        'tingkat_risiko_sdm',
        'status_sdm',
        'tanggal_bergabung',
        'asset_parent_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_bergabung' => 'datetime',
        'pengalaman_kerja' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->sdm_id)) {
                $model->sdm_id = (string) Str::uuid();
            }
        });
    }

    public function dinas(): BelongsTo
    {
        return $this->belongsTo(Dinas::class);
    }

    public function assetParent(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_parent_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Check if SDM is active
     */
    public function isActive(): bool
    {
        return $this->status_sdm === 'Aktif';
    }

    /**
     * Check if SDM has high risk level
     */
    public function isHighRisk(): bool
    {
        return $this->tingkat_risiko_sdm === 'High';
    }

    /**
     * Get formatted NIP or return indication that it's non-ASN
     */
    public function getFormattedNipAttribute(): string
    {
        return $this->nip ?: 'Non-ASN';
    }
}
