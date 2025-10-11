<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqBantuan extends Model
{
    use HasFactory;
    protected $table = 'faq_bantuans';

    protected $fillable = [
        'judul',
        'jawaban',
        'role_id',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
