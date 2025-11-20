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
     * Mendapatkan besaran risiko berdasarkan level
     */
    public static function getBesaranRisiko(int $possibility, int $impact): ?int
    {
        $config = self::where('level_possibility', $possibility)
            ->where('level_impact', $impact)
            ->first();

        return $config?->besaran_risiko;
    }

    /**
     * Mendapatkan kategori risiko berdasarkan besaran
     */
    public static function getRiskCategory(int $besaranRisiko): string
    {
        return match(true) {
            $besaranRisiko >= 1 && $besaranRisiko <= 6 => 'Rendah',
            $besaranRisiko >= 7 && $besaranRisiko <= 12 => 'Sedang',
            $besaranRisiko >= 13 && $besaranRisiko <= 20 => 'Tinggi',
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
            'Rendah' => '#86efac', // light green
            'Sedang' => '#fde047', // light yellow
            'Tinggi' => '#fdba74', // light orange
            'Sangat Tinggi' => '#fca5a5', // light red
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
                
                $besaran = $config?->besaran_risiko ?? ($possibility * $impact);
                $category = self::getRiskCategory($besaran);
                $color = self::getColorCode($besaran);
                
                // Determine risk class for styling
                $riskClass = match($category) {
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
