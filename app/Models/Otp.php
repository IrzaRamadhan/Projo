<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    use HasFactory;

    protected $table = 'otp';

    protected $fillable = [
        'user_id',
        'otp_code',
        'otp_expires_at',
        'otp_last_sent_at',
        'otp_attempts',
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
        'otp_last_sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
