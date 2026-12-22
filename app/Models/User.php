<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'level', 'aktif',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'aktif'             => 'boolean',
    ];

    // FIX: tambahkan konstanta ini
    public const LEVELS = ['super admin', 'admin', 'analis', 'owner', 'user'];
    public const LEVELS_ADMIN = ['super admin', 'admin'];

    public function entitas()
    {
        return $this->belongsToMany(
            Entitas::class, 'user_entitas',
            'user_id', 'kd_entitas', 'id', 'kd_entitas'
        )->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return in_array($this->level, self::LEVELS_ADMIN, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->level === 'super admin';
    }

    public function isAnalis(): bool
    {
        return $this->level === 'analis';
    }

    public function isOwner(): bool
    {
        return $this->level === 'owner';
    }

    public function kdEntitasDiizinkan(): array
    {
        if ($this->isAdmin() || $this->isOwner() || $this->isAnalis()) {
            return Entitas::pluck('kd_entitas')->all();
        }
        return $this->entitas()->pluck('entitas.kd_entitas')->all();
    }
}