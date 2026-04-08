<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password',
        'role', 'is_active', 'no_hp', 'foto',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password'   => 'hashed',
        'is_active'  => 'boolean',
    ];

    // ── Relasi ────────────────────────────────────────────
    public function jadwalServis()
    {
        return $this->hasMany(JadwalServis::class, 'mekanik_id');
    }

    // ── Helper ───────────────────────────────────────────
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMekanik(): bool
    {
        return $this->role === 'mekanik';
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->name, 0, 2));
    }
}
