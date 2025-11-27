<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RisikoPenilaian extends Model
{
    use HasFactory;

    protected $table = 'risiko_penilaian';

    protected $fillable = [
        'asset_id',
        'jenis',
        'kejadian',
        'penyebab',
        'kategori_risiko_id',
        'area_dampak_id',
        'pengendalian',
        'level_dampak_id',
        'level_kemungkinan_id',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function kategoriRisiko()
    {
        return $this->belongsTo(KategoriRisiko::class, 'kategori_risiko_id');
    }

    public function areaDampak()
    {
        return $this->belongsTo(AreaDampakRisiko::class, 'area_dampak_id');
    }

    public function levelDampak()
    {
        return $this->belongsTo(LevelDampakRisiko::class, 'level_dampak_id');
    }

    public function levelKemungkinan()
    {
        return $this->belongsTo(LevelKemungkinanRisiko::class, 'level_kemungkinan_id');
    }

    // Calculate besaran risiko
    public function getBesaranRisikoAttribute()
    {
        if ($this->levelKemungkinan && $this->levelDampak) {
            return $this->levelKemungkinan->nilai * $this->levelDampak->nilai;
        }
        return null;
    }

    // Get kategori risiko badge
    public function getKategoriRisikoBadgeAttribute()
    {
        if (!$this->besaran_risiko) {
            return '<span class="badge bg-secondary">Belum dinilai</span>';
        }
        
        $besaran = $this->besaran_risiko;
        
        // Determine category and color based on besaran
        if ($besaran <= 4) {
            $kategori = 'Sangat Rendah';
            $color = '#90EE90';
        } elseif ($besaran <= 8) {
            $kategori = 'Rendah';
            $color = '#FFFF00';
        } elseif ($besaran <= 12) {
            $kategori = 'Sedang';
            $color = '#FFA500';
        } elseif ($besaran <= 16) {
            $kategori = 'Tinggi';
            $color = '#FF6347';
        } else {
            $kategori = 'Sangat Tinggi';
            $color = '#FF0000';
        }
        
        $textColor = in_array($kategori, ['Sangat Rendah', 'Rendah']) ? '#000000' : '#FFFFFF';
        
        return '<span class="badge" style="background-color: ' . $color . '; color: ' . $textColor . ';">' . $kategori . '</span>';
    }
}
