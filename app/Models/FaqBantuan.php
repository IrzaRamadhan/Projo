<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqBantuan extends Model
{
    use HasFactory;

    protected $table = 'faq_bantuan';

    protected $fillable = [
        'pertanyaan',
        'jawaban',
        'kategori',
        'urutan',
        'is_active',
        'role_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Scope to get active FAQ items
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the role associated with the FAQ item
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}
