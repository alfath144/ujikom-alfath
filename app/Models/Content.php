<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Content extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'status',
        'title',
        'description',
        'file_path',
        'gallery_files',
        'cover_image',
        'user_id',
        'kategori_id',
        'approved_by',
        'approved_at',
        'rejection_reason'
    ];

    protected $casts = [
        'gallery_files' => 'array',
        'approved_at' => 'datetime',
    ];

    private function makePublicUrl(string $path): string
    {
        $normalized = str_replace('\\', '/', ltrim($path, '/'));
        // Remove leading public/ or storage/ if present to map to the public disk root
        if (str_starts_with($normalized, 'public/')) {
            $normalized = substr($normalized, 7);
        } elseif (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, 8);
        }
        // Prefer disk URL; fallback to asset if needed
        $relative = Storage::disk('public')->url($normalized); // usually '/storage/...'
        if ($relative) {
            return str_starts_with($relative, '/') ? url($relative) : $relative;
        }
        return asset('storage/' . $normalized);
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'approved_by');
    }

    // Interaction relationships
    public function likes()
    {
        return $this->morphMany(\App\Models\Like::class, 'likeable');
    }

    public function bookmarks()
    {
        return $this->morphMany(\App\Models\Bookmark::class, 'bookmarkable');
    }

    public function shares()
    {
        return $this->morphMany(\App\Models\Share::class, 'shareable');
    }

    public function komentar()
    {
        // Content model uses direct foreign key relationship
        if ($this->type === 'photo') {
            return $this->hasMany(\App\Models\Komentar::class, 'foto_id', 'id');
        } elseif ($this->type === 'gallery') {
            return $this->hasMany(\App\Models\Komentar::class, 'gallery_id', 'id');
        }
        
        // Return empty relationship for other types
        return $this->hasMany(\App\Models\Komentar::class, 'foto_id', 'id')->whereRaw('1 = 0');
    }

    // Helper methods for interactions
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    public function isBookmarkedBy($userId)
    {
        return $this->bookmarks()->where('user_id', $userId)->exists();
    }

    // Accessors for compatibility with Foto model
    public function getJudulAttribute()
    {
        return $this->title;
    }
    
    public function getDeskripsiAttribute()
    {
        return $this->description;
    }
    
    public function getFileAttribute()
    {
        return $this->file_path;
    }
    
    public function getGalleryIdAttribute()
    {
        return null; // User photos are always standalone
    }
    
    // Accessors
    public function getImageUrlAttribute()
    {
        if ($this->file_path) {
            return $this->makePublicUrl($this->file_path);
        }
        return null;
    }

    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image) {
            return $this->makePublicUrl($this->cover_image);
        }
        return null;
    }

    public function getGalleryImagesUrlsAttribute()
    {
        if ($this->gallery_files && is_array($this->gallery_files)) {
            return array_map(function($file) {
                return $this->makePublicUrl($file);
            }, $this->gallery_files);
        }
        return [];
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopePhotos($query)
    {
        return $query->where('type', 'photo');
    }

    public function scopeGalleries($query)
    {
        return $query->where('type', 'gallery');
    }

    // Status helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function approve($approvedBy): void
    {
        $this->update([
            'status' => 'published',
            'approved_by' => $approvedBy,
            'approved_at' => now(),
            'rejection_reason' => null
        ]);
    }

    public function reject($rejectionReason, $rejectedBy): void
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $rejectedBy,
            'approved_at' => now(),
            'rejection_reason' => $rejectionReason
        ]);
    }
}