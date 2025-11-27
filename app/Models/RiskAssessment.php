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
        // 'dinas_id', // TODO: Field removed from migration
        'user_id',
        'asset_id',
        'sasaran_spbe_id',
        'jenis_risiko',
        'area_dampak_id',
        'level_kemungkinan_id',
        'level_dampak_id',
        'besaran_risiko',
        'kategori_risiko_id',
        'penyebab_risiko',
        'dampak_risiko',
        'sistem_pengendalian',
        'kontrol_yang_ada',
        'opsi_penanganan',
        'keputusan_penanganan',
        'tingkat_risiko_saat_ini',
        'pemilik_risiko',
        'mitigasi_risiko',
        'rencana_tindak_lanjut',
        'pic_id',
        'target_date',
        'status',
    ];

    protected $casts = [
        'target_date' => 'date',
        'tingkat_risiko_saat_ini' => 'string',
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
        return $this->belongsTo(AssetBarang::class, 'asset_id');
    }

    public function sasaranSpbe()
    {
        return $this->belongsTo(RiskSetting::class, 'sasaran_spbe_id');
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

    // Scopes untuk query filtering berdasarkan role
    public function scopeForDinas($query, $dinasId)
    {
        // return $query->where('dinas_id', $dinasId); // TODO: Field removed from migration
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByRole($query, $user)
    {
        // Diskominfo dan Auditor bisa lihat semua
        if ($user->hasRole(['diskominfo', 'auditor'])) {
            return $query;
        }
        
        // Admin dinas dan OPD hanya bisa lihat data dinas mereka
        if ($user->hasRole(['admin dinas', 'opd'])) {
            // return $query->where('dinas_id', $user->dinas_id); // TODO: Field removed from migration
        }
        
        // Default: hanya data yang dibuat user sendiri
        return $query->where('user_id', $user->id);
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
        // Jika tidak ada besaran risiko, tampilkan belum dinilai
        if (!$this->besaran_risiko) {
            return '<span class="badge bg-secondary">Belum dinilai</span>';
        }
        
        // Dapatkan kategori dan warna berdasarkan besaran risiko
        $kategori = \App\Models\RiskMatrixConfig::getRiskCategory($this->besaran_risiko);
        $color = \App\Models\RiskMatrixConfig::getColorCode($this->besaran_risiko);
        
        // Tentukan warna teks berdasarkan kategori untuk kontras yang baik
        $textColor = match($kategori) {
            'Sangat Rendah' => '#1e3a8a', // dark blue
            'Rendah' => '#065f46', // dark green
            'Sedang' => '#713f12', // dark brown
            'Tinggi' => '#7c2d12', // dark orange
            'Sangat Tinggi' => '#7f1d1d', // dark red
            default => '#ffffff',
        };
        
        return '<span class="badge" style="background-color: ' . $color . '; color: ' . $textColor . ';">' . $kategori . '</span>';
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
