<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeraturanRisiko extends Model
{
    protected $table = 'peraturan_risiko';

    protected $fillable = [
        'nama_peraturan',
        'amanat',
        'created_by',
    ];

    /**
     * Relasi ke user yang membuat peraturan
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
