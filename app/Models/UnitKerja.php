<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Using singular 'unit_kerja' per request.
     *
     * @var string
     */
    protected $table = 'unit_kerja';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'dinas_id',
    ];

    /**
     * Get the dinas that owns the unit kerja.
     */
    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }
}
