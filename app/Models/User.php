<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids, SoftDeletes;

    protected $fillable = [
        'email',
        'phone_number',
        'password',
        'first_name',
        'last_name',
        'avatar_url',
        'role',
        'status',
        'email_verified_at',
        'phone_verified_at',
        'two_factor_secret',
        'two_factor_enabled',
        'preferred_language',
        'preferred_currency',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'   => 'datetime',
            'phone_verified_at'   => 'datetime',
            'last_login_at'       => 'datetime',
            'password'            => 'hashed',
            'two_factor_enabled'  => 'boolean',
        ];
    }

    // Nom complet calculé
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    // Relations
    public function oauthAccounts()
    {
        return $this->hasMany(OauthAccount::class);
    }

    public function addresses()
    {
        return $this->hasMany(UserAddress::class);
    }

    public function store()
    {
        return $this->hasOne(Store::class, 'owner_id');
    }

    public function loyaltyAccount()
    {
        return $this->hasOne(LoyaltyAccount::class);
    }

    // Helpers rôle
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isVendor(): bool
    {
        return $this->role === 'vendor';
    }

    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }

    public function isModerator(): bool
    {
        return $this->role === 'moderator';
    }

    /** Vrai si admin ou modérateur */
    public function canModerate(): bool
    {
        return in_array($this->role, ['admin', 'moderator']);
    }

    // Helpers 2FA
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_enabled && ! empty($this->phone_number);
    }
}
