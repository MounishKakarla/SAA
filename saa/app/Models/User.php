<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
        'exact_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'exact_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'exact_token'       => 'encrypted:array', // Encrypted JSON token storage
            'is_active'         => 'boolean',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function companies()
    {
        return $this->belongsToMany(Company::class);
    }

    // -------------------------------------------------------------------------
    // Role Helpers
    // -------------------------------------------------------------------------

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAccountant(): bool
    {
        return in_array($this->role, ['accountant', 'jr_accountant']);
    }

    public function hasExactToken(): bool
    {
        return ! empty($this->exact_token);
    }

    public function exactTokenExpired(): bool
    {
        if (! $this->hasExactToken()) {
            return true;
        }

        $expiresAt = $this->exact_token['expires_at'] ?? 0;

        return now()->timestamp >= $expiresAt;
    }
}
