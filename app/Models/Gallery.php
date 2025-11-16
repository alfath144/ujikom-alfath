<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'gallery';
    
    protected $fillable = [
        'nama',
        'deskripsi',
        'cover_image',
        'kategori_id',
        'user_id',
        'role',
        'username_uploader',
        'views',
        'created_at',
        'updated_at'
    ];

    protected $appends = ['cover_image_url'];

    // Relasi dengan User (tabel users - untuk user biasa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relasi dengan Petugas (tabel petugas_new - untuk admin/super admin)
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'user_id', 'id');
    }
    
    // Accessor untuk mendapatkan uploader yang benar (petugas atau user)
    public function getUploaderAttribute()
    {
        // Load relasi jika belum di-load
        if (!$this->relationLoaded('petugas')) {
            $this->load('petugas');
        }
        if (!$this->relationLoaded('user')) {
            $this->load('user');
        }
        
        // Cek apakah ada petugas dengan user_id ini
        if ($this->petugas) {
            return $this->petugas;
        }
        // Jika tidak, gunakan user biasa
        return $this->user;
    }
    
    // Accessor untuk nama uploader
    public function getUploaderNameAttribute()
    {
        $uploader = $this->uploader;
        if ($uploader) {
            // Untuk petugas (tabel petugas_new) gunakan field 'name'
            // Untuk user (tabel users) gunakan field 'nama' atau 'username'
            return $uploader->name ?? $uploader->nama ?? $uploader->username ?? 'Unknown';
        }
        return 'Unknown';
    }
    
    // Accessor untuk role uploader
    public function getUploaderRoleAttribute()
    {
        $uploader = $this->uploader;
        if ($uploader && isset($uploader->role)) {
            return $uploader->role;
        }
        return null;
    }

    // Relasi dengan Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Relasi dengan Foto
    public function fotos()
    {
        return $this->hasMany(Foto::class);
    }

    // Relasi dengan Komentar
    public function komentar()
    {
        return $this->hasMany(Komentar::class, 'gallery_id');
    }

    // Relasi dengan Like
    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }

    // Relasi dengan Share
    public function shares()
    {
        return $this->morphMany(Share::class, 'shareable');
    }

    // Relasi dengan Bookmark
    public function bookmarks()
    {
        return $this->morphMany(Bookmark::class, 'bookmarkable');
    }

    // Accessor untuk jumlah like
    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    // Accessor untuk jumlah share
    public function getSharesCountAttribute()
    {
        return $this->shares()->count();
    }

    // Accessor untuk jumlah bookmark
    public function getBookmarksCountAttribute()
    {
        return $this->bookmarks()->count();
    }

    // Check if user has liked this gallery
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    // Check if user has bookmarked this gallery
    public function isBookmarkedBy($userId)
    {
        return $this->bookmarks()->where('user_id', $userId)->exists();
    }

    // Accessor untuk jumlah foto
    public function getJumlahFotoAttribute()
    {
        return $this->fotos()->count();
    }

    // Method untuk increment views
    public function incrementViews()
    {
        $this->increment('views');
        return $this;
    }

    // Method untuk menghitung popularity score
    public function getPopularityScoreAttribute()
    {
        $views = $this->views ?? 0;
        $likes = $this->likes_count ?? 0;
        $comments = $this->komentar()->count();
        $shares = $this->shares_count ?? 0;
        $bookmarks = $this->bookmarks_count ?? 0;
        
        // score = (views * 1) + (likes * 2) + (comments * 3) + (shares * 4) + (bookmarks * 2)
        return ($views * 1) + ($likes * 2) + ($comments * 3) + ($shares * 4) + ($bookmarks * 2);
    }

    // Accessor untuk cover image URL
    public function getCoverImageUrlAttribute()
    {
        \Log::info('Getting cover image URL', [
            'gallery_id' => $this->id,
            'has_manual_cover' => !empty($this->cover_image),
            'manual_cover_path' => $this->cover_image
        ]);
        
        // Jika ada cover_image manual, gunakan cover_image
        if ($this->cover_image) {
            $relativePath = $this->cover_image;
            // Remove 'public/' prefix if it exists
            if (str_starts_with($relativePath, 'public/')) {
                $relativePath = substr($relativePath, 7);
            }
            $url = asset('storage/' . ltrim($relativePath, '/'));
            \Log::info('Using manual cover', ['url' => $url]);
            return $url;
        }
        
        // Jika tidak ada cover_image manual, gunakan foto TERAKHIR (latest/most recent)
        // Ini adalah AUTO COVER yang selalu update ke foto terbaru
        $lastFoto = $this->fotos()->latest('created_at')->first();
        
        \Log::info('Looking for last photo', [
            'found' => !is_null($lastFoto),
            'foto_id' => $lastFoto ? $lastFoto->id : null,
            'foto_path' => $lastFoto ? $lastFoto->file_path : null
        ]);
        
        if ($lastFoto) {
            // Gunakan accessor image_url dari model Foto
            $url = $lastFoto->image_url;
            \Log::info('Using last photo as auto-cover', ['url' => $url]);
            return $url;
        }
        
        // Jika tidak ada foto sama sekali, gunakan default
        \Log::info('No photos found, using default');
        return asset('images/default-gallery.jpg');
    }
}
