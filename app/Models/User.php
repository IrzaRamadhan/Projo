<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'google_id',
        'avatar',
        'profile',
        'alamat',
        'dinas_id',
        'role_id',
        'status',
        'otp_code',
        'otp_expires_at',
        'otp_last_sent_at',
        'otp_attempts',
        'status_verifikasi',
        'aksi_type',
        'verifikator_id',
        'tanggal_verifikasi',
        'catatan_verifikasi',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'otp_expires_at' => 'datetime',
            'otp_last_sent_at' => 'datetime',
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    
    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    public function verifikasiUsers()
    {
        return $this->hasMany(User::class, 'verifikator_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function createdUsers()
    {
        return $this->hasMany(User::class, 'created_by');
    }

    public function updatedUsers()
    {
        return $this->hasMany(User::class, 'updated_by');
    }

    /**
     * Check if user has a specific role or one of the given roles
     * 
     * @param string|array $roleNames Single role name or array of role names
     * @return bool
     */
    public function hasRole(string|array $roleNames): bool
    {
        if (!$this->role) {
            return false;
        }

        // If single string, convert to array
        if (is_string($roleNames)) {
            $roleNames = [$roleNames];
        }

        foreach ($roleNames as $roleName) {
            if (strtolower($this->role->name) === strtolower($roleName)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if user has any of the given roles (alias for hasRole)
     * 
     * @param array $roleNames
     * @return bool
     */
    public function hasAnyRole(array $roleNames): bool
    {
        return $this->hasRole($roleNames);
    }
}
