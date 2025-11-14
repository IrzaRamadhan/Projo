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
        'tanggal_perolehan',
        'kondisi',
        'lampiran_file',
        'lampiran_link',
        'keterangan',
        'asset_parent_id',
        'is_parent',
        'is_child',
    ];

    protected $casts = [
        'is_parent' => 'boolean',
        'is_child' => 'boolean',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function subKategori()
    {
        return $this->belongsTo(SubKategori::class);
    }

    public function penanggungJawab()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function parentAsset()
    {
        return $this->belongsTo(Asset::class, 'asset_parent_id');
    }

    public function childAssets()
    {
        return $this->hasMany(AssetBarang::class, 'asset_parent_id', 'asset_id');
    }
}
