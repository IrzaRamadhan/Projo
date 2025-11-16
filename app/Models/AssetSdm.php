<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetSdm extends Model
{
    use HasFactory;

    protected $table = 'asset_sdms';

    protected $fillable = [
        'asset_id',
        'unit_kerja_id',
        'nip',
        'jabatan',
        'catatan',
        'last_maintenance_date',
        'next_maintenance_date',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    /**
     * Relasi ke sertifikat kompetensi SDM
     */
    public function sertifikats()
    {
        return $this->hasMany(AssetSdmSertifikat::class, 'asset_sdm_id');
    }
    
    /**
     * Helper untuk cek apakah sudah waktunya maintenance
     */
    public function needsMaintenance()
    {
        if (!$this->next_maintenance_date) {
            return true; // Belum pernah maintenance
        }
        return now()->gte($this->next_maintenance_date);
    }
}
