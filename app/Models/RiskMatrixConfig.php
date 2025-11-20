<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskMatrixConfig extends Model
{
    protected $fillable = [
        'level_possibility',
        'level_impact',
        'besaran_risiko',
        'risk_category',
        'color_code',
    ];

    protected $casts = [
        'level_possibility' => 'integer',
        'level_impact' => 'integer',
        'besaran_risiko' => 'integer',
    ];

    /**
     * Mendapatkan besaran risiko berdasarkan level kemungkinan dan dampak
     * Sesuai dengan matriks 5x5 standar
     */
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
     * Mendapatkan kategori risiko berdasarkan besaran
     * Level risiko berdasarkan matriks:
     * 1-5 = Sangat Rendah (Biru)
     * 6-10 = Rendah (Hijau)
     * 11-15 = Sedang (Kuning)
     * 16-20 = Tinggi (Jingga)
     * 21-25 = Sangat Tinggi (Merah)
     */
    public static function getRiskCategory(int $besaranRisiko): string
    {
        return match(true) {
            $besaranRisiko >= 1 && $besaranRisiko <= 5 => 'Sangat Rendah',
            $besaranRisiko >= 6 && $besaranRisiko <= 10 => 'Rendah',
            $besaranRisiko >= 11 && $besaranRisiko <= 15 => 'Sedang',
            $besaranRisiko >= 16 && $besaranRisiko <= 20 => 'Tinggi',
            $besaranRisiko >= 21 && $besaranRisiko <= 25 => 'Sangat Tinggi',
            default => 'Tidak Terdefinisi',
        };
    }

    /**
     * Mendapatkan kode warna berdasarkan besaran
     */
    public static function getColorCode(int $besaranRisiko): string
    {
        $category = self::getRiskCategory($besaranRisiko);
        
        return match($category) {
            'Sangat Rendah' => '#93c5fd', // biru (blue)
            'Rendah' => '#86efac', // hijau (green)
            'Sedang' => '#fde047', // kuning (yellow)
            'Tinggi' => '#fdba74', // jingga (orange)
            'Sangat Tinggi' => '#f87171', // merah (red)
            default => '#d1d5db', // light gray
        };
    }

    /**
     * Mendapatkan semua matriks dalam format grid 5x5
     */
    public static function getMatrixGrid(): array
    {
        $matrix = [];
        
        for ($possibility = 1; $possibility <= 5; $possibility++) {
            for ($impact = 1; $impact <= 5; $impact++) {
                $config = self::where('level_possibility', $possibility)
                    ->where('level_impact', $impact)
                    ->first();
                
                $besaran = $config?->besaran_risiko ?? self::getBesaranRisiko($possibility, $impact);
                $category = self::getRiskCategory($besaran);
                $color = self::getColorCode($besaran);
                
                // Determine risk class for styling
                $riskClass = match($category) {
                    'Sangat Rendah' => 'risk-very-low',
                    'Rendah' => 'risk-low',
                    'Sedang' => 'risk-medium',
                    'Tinggi' => 'risk-high',
                    'Sangat Tinggi' => 'risk-very-high',
                    default => 'risk-undefined'
                };
                
                $matrix[] = [
                    'level_possibility' => $possibility,
                    'level_impact' => $impact,
                    'besaran_risiko' => $besaran,
                    'risk_category' => $category,
                    'color' => $color,
                    'risk_class' => $riskClass,
                ];
            }
        }
        
        return $matrix;
    }
}
