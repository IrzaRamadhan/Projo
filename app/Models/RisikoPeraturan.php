<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RisikoPeraturan extends Model
{
    use HasFactory;

    protected $table = 'risiko_peraturan';

    protected $fillable = [
        'nama',
        'amanat',
    ];
}
