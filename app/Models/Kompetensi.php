<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kompetensi extends Model
{
    use HasFactory;

    protected $table = 'kompetensi';

    protected $fillable = [
        'nama',
    ];

    public function maintenanceSdms()
    {
        return $this->hasMany(MaintenanceSdm::class, 'kompetensi_id');
    }
}
