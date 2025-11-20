<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiskAssessment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'judul_risiko',
        'deskripsi_risiko',
        'dinas_id',
        'user_id',
        'asset_id',
        'area_dampak_id',
        'level_kemungkinan_id',
        'level_dampak_id',
        'besaran_risiko',
        'kategori_risiko_id',
        'penyebab_risiko',
        'dampak_risiko',
        'mitigasi_risiko',
        'rencana_tindak_lanjut',
        'pic_id',
        'target_date',
        'status',
    ];

    protected $casts = [
        'target_date' => 'date',
    ];

    // Relationships
    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_id');
    }

    public function areaDampak()
    {
        return $this->belongsTo(RiskSetting::class, 'area_dampak_id');
    }

    public function levelKemungkinan()
    {
        return $this->belongsTo(RiskSetting::class, 'level_kemungkinan_id');
    }

    public function levelDampak()
    {
        return $this->belongsTo(RiskSetting::class, 'level_dampak_id');
    }

    public function kategoriRisiko()
    {
        return $this->belongsTo(RiskSetting::class, 'kategori_risiko_id');
    }

    // Accessor untuk status badge
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'draft' => '<span class="badge bg-secondary-subtle text-secondary">Draft</span>',
            'active' => '<span class="badge bg-warning-subtle text-warning">Aktif</span>',
            'mitigated' => '<span class="badge bg-info-subtle text-info">Dimitigasi</span>',
            'closed' => '<span class="badge bg-success-subtle text-success">Selesai</span>',
        ];
        
        return $badges[$this->status] ?? $badges['draft'];
    }

    // Accessor untuk kategori risiko badge
    public function getKategoriRisikoBadgeAttribute()
    {
        if (!$this->kategoriRisiko) {
            return '<span class="badge bg-secondary">Belum dinilai</span>';
        }
        
        $color = $this->kategoriRisiko->color ?? '#6c757d';
        return '<span class="badge" style="background-color: ' . $color . '">' . $this->kategoriRisiko->name . '</span>';
    }

    // Calculate besaran risiko
    public function calculateBesaranRisiko()
    {
        if ($this->levelKemungkinan && $this->levelDampak) {
            return $this->levelKemungkinan->value * $this->levelDampak->value;
        }
        return null;
    }

    // Determine kategori risiko based on besaran risiko
    public function determineKategoriRisiko()
    {
        $besaran = $this->besaran_risiko;
        
        if (!$besaran) {
            return null;
        }
        
        // Get kategori risiko based on matrix configuration
        $matrixConfig = \App\Models\RiskMatrixConfig::where('level_kemungkinan_id', $this->level_kemungkinan_id)
            ->where('level_dampak_id', $this->level_dampak_id)
            ->first();
        
        return $matrixConfig ? $matrixConfig->kategori_risiko_id : null;
    }
}
