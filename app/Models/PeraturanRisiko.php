<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeraturanRisiko extends Model
{
    protected $table = 'risiko_peraturan';

    protected $fillable = [
        'nama_peraturan',
        'amanat',
    ];

    // created_by field removed from migration
}
