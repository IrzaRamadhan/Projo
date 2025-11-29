<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RisikoMatrix extends Model
{
    use HasFactory;

    protected $table = 'risiko_matrix';

    protected $fillable = [
        'level_kemungkinan_id',
        'level_dampak_id',
        'besaran',
        'klasifikasi',
    ];

    public function levelKemungkinan()
    {
        return $this->belongsTo(LevelKemungkinanRisiko::class, 'level_kemungkinan_id');
    }

    public function levelDampak()
    {
        return $this->belongsTo(LevelDampakRisiko::class, 'level_dampak_id');
    }

    /**
     * Get the matrix grid for display
     */
    public static function getMatrixGrid()
    {
        $levelKemungkinan = LevelKemungkinanRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();
        $levelDampak = LevelDampakRisiko::where('is_active', true)->orderBy('nilai', 'asc')->get();

        $grid = [];
        foreach ($levelKemungkinan as $kemungkinan) {
            foreach ($levelDampak as $dampak) {
                $matrix = self::where('level_kemungkinan_id', $kemungkinan->id)
                    ->where('level_dampak_id', $dampak->id)
                    ->first();

                $besaran = $matrix->besaran ?? ($kemungkinan->nilai * $dampak->nilai);
                $klasifikasi = $matrix->klasifikasi ?? self::getKlasifikasi($besaran);

                $grid[] = [
                    'level_kemungkinan_id' => $kemungkinan->id,
                    'level_dampak_id' => $dampak->id,
                    'besaran' => $besaran,
                    'klasifikasi' => $klasifikasi,
                    'risk_class' => self::getRiskClass($besaran),
                ];
            }
        }

        return $grid;
    }

    public static function getBesaranRisiko(int $possibility, int $impact): int
    {
        // Matriks 5x5 standar sesuai gambar
        $matrix = [
            1 => [1 => 1, 2 => 3, 3 => 5, 4 => 8, 5 => 20],
            2 => [1 => 2, 2 => 7, 3 => 11, 4 => 13, 5 => 21],
            3 => [1 => 4, 2 => 10, 3 => 14, 4 => 17, 5 => 22],
            4 => [1 => 6, 2 => 12, 3 => 16, 4 => 19, 5 => 24],
            5 => [1 => 9, 2 => 15, 3 => 18, 4 => 23, 5 => 25],
        ];

        return $matrix[$possibility][$impact] ?? 0;
    }
    /**
     * Get risk CSS class based on besaran
     */
    public static function getRiskClass($besaran)
    {
        if ($besaran >= 21) return 'risk-very-high';
        if ($besaran >= 16) return 'risk-high';
        if ($besaran >= 11) return 'risk-medium';
        if ($besaran >= 6) return 'risk-low';
        return 'risk-very-low';
    }

    /**
     * Get risk classification based on besaran
     */
    public static function getKlasifikasi($besaran)
    {
        // if ($besaran >= 15) return 'Sangat Tinggi';
        // if ($besaran >= 10) return 'Tinggi';
        // if ($besaran >= 6) return 'Sedang';
        // if ($besaran >= 3) return 'Rendah';
        // return 'Sangat Rendah';

        return match (true) {
            $besaran >= 1 && $besaran <= 5 => 'Sangat Rendah',
            $besaran >= 6 && $besaran <= 10 => 'Rendah',
            $besaran >= 11 && $besaran <= 15 => 'Sedang',
            $besaran >= 16 && $besaran <= 20 => 'Tinggi',
            $besaran >= 21 && $besaran <= 25 => 'Sangat Tinggi',
            default => 'Tidak Terdefinisi',
        };
    }

    /**
     * Get color code based on besaran
     */
    public static function getColorCode($besaran)
    {
        if ($besaran >= 15) return '#dc3545'; // red
        if ($besaran >= 10) return '#fd7e14'; // orange
        if ($besaran >= 6) return '#ffc107'; // yellow
        if ($besaran >= 3) return '#28a745'; // green
        return '#17a2b8'; // blue
    }
}
