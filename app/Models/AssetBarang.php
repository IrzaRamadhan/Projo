<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetBarang extends Model
{
    use HasFactory;

    protected $table = 'asset_barangs';

    protected $fillable = [
        'asset_id',
        'sub_kategori_id',
        'penanggung_jawab',
        'vendor_id',
        'nilai_perolehan',
        'lampiran_file',
        'lampiran_link',
        'asset_parent_id',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function penanggungJawab()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
