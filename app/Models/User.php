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
        'profile',
        'alamat',
        'unit_kerja_id',
        'role_id',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function otp()
    {
        return $this->hasOne(Otp::class, 'user_id');
    }

    public function assetsAsPenanggungJawab()
    {
        return $this->hasMany(Asset::class, 'penanggung_jawab_id');
    }

    public function decommissionsAsPengusul()
    {
        return $this->hasMany(Decommission::class, 'pengusul_id');
    }

    public function decommissionsAsVerifikator()
    {
        return $this->hasMany(Decommission::class, 'verifikator_id');
    }

    public function disposalsAsPengusul()
    {
        return $this->hasMany(Disposal::class, 'pengusul_id');
    }

    public function disposalsAsVerifikator()
    {
        return $this->hasMany(Disposal::class, 'verifikator_id');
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
            if (strtolower($this->role->nama) === strtolower($roleName)) {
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
