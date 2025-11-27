<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Decommission extends Model
{
    use HasFactory;

    protected $table = 'decommission';

    protected $fillable = [
        'asset_id',
        'pengusul_id',
        'verifikator_id',
        'alasan',
        'catatan_verif',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function pengusul()
    {
        return $this->belongsTo(User::class, 'pengusul_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }
}
