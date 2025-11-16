<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Komentar extends Model
{
    use HasFactory;

    protected $table = 'komentar';
    
    protected $fillable = [
        'isi',
        'user_id',
        'foto_id',
        'gallery_id',
        'parent_id'
    ];

    // Enable timestamps
    public $timestamps = true;

    // Relasi dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan Petugas
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'user_id');
    }

    // Get user name (works for both User and Petugas)
    public function getUserNameAttribute()
    {
        $user = User::find($this->user_id);
        if ($user) {
            return $user->nama;
        }
        
        $petugas = Petugas::find($this->user_id);
        if ($petugas) {
            return $petugas->nama;
        }
        
        return 'Unknown User';
    }

    // Relasi dengan Foto
    public function foto()
    {
        return $this->belongsTo(Foto::class);
    }

    // Relasi dengan Gallery
    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    // Self relation for replies
    public function parent()
    {
        return $this->belongsTo(Komentar::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Komentar::class, 'parent_id');
    }
}
