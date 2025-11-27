<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceBarang extends Model
{
    use HasFactory;

    protected $table = 'maintenance_barang';

    protected $fillable = [
        'asset_id',
        'vendor_id',
        'jenis',
        'biaya',
        'bukti',
        'catatan',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}
