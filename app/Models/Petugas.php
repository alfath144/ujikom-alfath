<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Petugas extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'petugas_new';
    
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the guard that should be used for authentication.
     */
    public function getGuardName(): string
    {
        return 'petugas';
    }

    // Check if user is admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Check if user is super admin
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin' || $this->role === 'superadmin';
    }

    // Check if user is petugas
    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    // Check if user is active
    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    // Get display name
    public function getDisplayNameAttribute(): string
    {
        return $this->name;
    }

    // Get role display name
    public function getRoleDisplayAttribute(): string
    {
        return ucfirst($this->role);
    }

    // Get full display info
    public function getFullDisplayAttribute(): string
    {
        return $this->name . ' (' . $this->username . ')';
    }

    // Relasi dengan Komentar (untuk kompatibilitas)
    public function komentar()
    {
        return $this->hasMany(Komentar::class, 'user_id');
    }

    // Relasi dengan Foto
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'user_id', 'id');
    }

    // Relasi dengan Gallery
    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'user_id', 'id');
    }
}
