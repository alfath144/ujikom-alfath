<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'username',
        'email',
        'phone',
        'password',
        'otp_code',
        'otp_expires_at',
        'is_verified',
        'status',
        'role',
        'admin_request_status',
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
            'otp_expires_at' => 'datetime',
            'is_verified' => 'boolean',
        ];
    }

    // Accessor untuk name (kompatibilitas dengan Laravel)
    public function getNameAttribute()
    {
        return $this->nama;
    }

    // Mutator untuk name (kompatibilitas dengan Laravel)
    public function setNameAttribute($value)
    {
        $this->nama = $value;
    }

    // Relasi dengan Foto
    public function fotos()
    {
        return $this->hasMany(Foto::class);
    }

    // Relasi dengan Gallery
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    // Relasi dengan Komentar
    public function komentar()
    {
        return $this->hasMany(Komentar::class);
    }

    // Alternative relation name for komentars (plural)
    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }

    // Relasi dengan Like
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Relasi dengan Share
    public function shares()
    {
        return $this->hasMany(Share::class);
    }

    // Relasi dengan Bookmark
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    // Relasi dengan Post
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Relasi dengan Profile
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    // Method helper untuk role
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function canAccessAdmin()
    {
        return $this->isSuperAdmin() || $this->isAdmin();
    }

    // Status management methods
    public function getActualStatusAttribute()
    {
        if ($this->status === 'blocked') {
            return 'blocked';
        }
        
        return $this->is_verified ? 'verified' : 'unverified';
    }

    public function isBlocked()
    {
        return $this->status === 'blocked';
    }

    public function isVerified()
    {
        return $this->is_verified && $this->status !== 'blocked';
    }

    public function isUnverified()
    {
        return !$this->is_verified && $this->status !== 'blocked';
    }

    public function markAsVerified()
    {
        $this->update([
            'is_verified' => true,
            'status' => 'verified',
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);
    }

    public function markAsUnverified()
    {
        $this->update([
            'is_verified' => false,
            'status' => 'unverified',
        ]);
    }

    public function block()
    {
        $this->update(['status' => 'blocked']);
    }

    public function unblock()
    {
        $newStatus = $this->is_verified ? 'verified' : 'unverified';
        $this->update(['status' => $newStatus]);
    }

    // Scopes for filtering users
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true)->where('status', '!=', 'blocked');
    }

    public function scopeUnverified($query)
    {
        return $query->where('is_verified', false)->where('status', '!=', 'blocked');
    }

    public function scopeBlocked($query)
    {
        return $query->where('status', 'blocked');
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeSearchByName($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
              ->orWhere('username', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }
}
