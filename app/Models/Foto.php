<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto';
    
    protected $fillable = [
        'judul',
        'deskripsi',
        'file_path',
        'kategori_id',
        'gallery_id',
        'user_id',
        'role',
        'username_uploader',
        'created_at',
        'updated_at'
    ];

    protected $appends = ['image_url', 'full_path', 'likes_count', 'shares_count', 'bookmarks_count'];

    // Relasi dengan User (tabel users - untuk user biasa)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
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
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi dengan Gallery
    public function gallery()
    {
        return $this->belongsTo(Gallery::class, 'gallery_id');
    }

    // Relasi dengan Komentar
    public function komentar()
    {
        return $this->hasMany(Komentar::class);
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

    // Check if user has liked this foto
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    // Check if user has bookmarked this foto
    public function isBookmarkedBy($userId)
    {
        return $this->bookmarks()->where('user_id', $userId)->exists();
    }

    /**
     * Get the URL for the photo
     *
     * @return string|null
     */
    public function getImageUrlAttribute()
    {
        // If file_path starts with http, it's an external URL
        if ($this->file_path && (strpos($this->file_path, 'http') === 0 || strpos($this->file_path, '//') === 0)) {
            return $this->file_path;
        }
        
        // Use file_path if available, otherwise use file
        $path = $this->file_path ?: $this->file;
        
        // If no path is available, return null
        if (empty($path)) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }
        
        // Normalize the path
        $path = str_replace('\\', '/', $path); // Convert backslashes to forward slashes
        $path = ltrim($path, '/'); // Remove leading slashes
        
        // Remove any storage or public prefixes if they exist
        $path = preg_replace('#^(storage|public)/#', '', $path);
        
        // Always generate the public URL; frontends may use onerror fallback if missing
        return asset('storage/' . $path);
    }

    /**
     * Get the full path to the photo
     *
     * @return string
     */
    public function getFullPathAttribute()
    {
        $path = $this->file_path ?: $this->file;
        if (empty($path)) {
            return '';
        }

        // If it's a full URL, return empty string as it's not a local file
        if (filter_var($path, FILTER_VALIDATE_URL) || 
            strpos($path, 'http') === 0 || 
            strpos($path, '//') === 0) {
            return '';
        }
        
        // Normalize the path
        $path = str_replace('\\', '/', $path); // Convert backslashes to forward slashes
        $path = ltrim($path, '/'); // Remove leading slashes
        
        // Remove any storage or public prefixes if they exist
        $path = preg_replace('#^(storage|public)/#', '', $path);
        
        // Build the full path to the file in the storage
        $fullPath = storage_path('app/public/' . $path);
        
        // Verify the file exists and is readable
        if (file_exists($fullPath) && is_readable($fullPath)) {
            return $fullPath;
        }
        
        // Log missing files for debugging
        \Log::warning("File not found or not readable: " . $fullPath);
        return '';
    }

    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        // Delete the file when the model is deleted
        static::deleting(function ($foto) {
            try {
                // Get the file path
                $filePath = $foto->file_path ?: $foto->file;
                if (empty($filePath)) {
                    return;
                }
                
                // Normalize the path
                $filePath = str_replace('\\', '/', $filePath);
                $filePath = ltrim($filePath, '/');
                $filePath = preg_replace('#^(storage|public)/#', '', $filePath);
                
                // Delete the file if it exists
                $fullPath = storage_path('app/public/' . $filePath);
                if (file_exists($fullPath) && is_file($fullPath)) {
                    @unlink($fullPath);
                    \Log::info('Deleted file: ' . $fullPath);
                }
                
                // Also try deleting through Storage in case it's a different disk
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            } catch (\Exception $e) {
                \Log::error('Error deleting file: ' . $e->getMessage());
            }
        });
    }
}
