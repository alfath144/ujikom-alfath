<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformationSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'title',
        'content',
        'image',
        'images', // Multiple images support
        // Location fields
        'address',
        'map_embed',
        // Contact fields
        'phone_number',
        'email',
        'instagram',
        'tiktok',
        'youtube',
        'telegram',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'images' => 'array', // Cast JSON to array
    ];

    protected $appends = ['image_url', 'images_urls'];

    /**
     * Get the user who created this information section
     */
    public function creator()
    {
        return $this->belongsTo(Petugas::class, 'created_by');
    }

    /**
     * Get the user who last updated this information section
     */
    public function updater()
    {
        return $this->belongsTo(Petugas::class, 'updated_by');
    }

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return null;
        }
        
        return $this->normalizeImageUrl($this->image);
    }

    /**
     * Get multiple images URLs
     */
    public function getImagesUrlsAttribute()
    {
        if (empty($this->images) || !is_array($this->images)) {
            return [];
        }
        
        return array_map(function($imagePath) {
            return $this->normalizeImageUrl($imagePath);
        }, $this->images);
    }

    /**
     * Normalize image URL
     * Uses serve_information_image.php as primary (always works)
     * Falls back to /storage/ if needed
     */
    private function normalizeImageUrl($imagePath)
    {
        if (empty($imagePath)) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return $imagePath;
        }
        
        // Normalize the path
        $path = str_replace('\\', '/', $imagePath); // Convert backslashes to forward slashes
        $path = ltrim($path, '/'); // Remove leading slashes
        
        // Remove any storage or public prefixes if they exist
        $path = preg_replace('#^(storage|public)/#', '', $path);
        
        // Use serve script as primary (bulletproof solution)
        try {
            $request = request();
            if ($request && $request->getSchemeAndHttpHost()) {
                return $request->getSchemeAndHttpHost() . '/serve_information_image.php?file=' . urlencode($path);
            }
        } catch (\Exception $e) {
            // No request context
        }
        
        return url('/serve_information_image.php?file=' . urlencode($path));
    }

    /**
     * Get category display name
     */
    public function getCategoryDisplayAttribute()
    {
        $categories = [
            'profile' => 'School Profile',
            'majors' => 'Majors',
            'extracurricular' => 'Extracurricular Activities',
            'achievement' => 'Achievements',
            'location' => 'Location',
            'contact' => 'Contact',
        ];

        return $categories[$this->category] ?? $this->category;
    }

    /**
     * Get category badge color
     */
    public function getCategoryColorAttribute()
    {
        $colors = [
            'profile' => 'primary',
            'majors' => 'success',
            'extracurricular' => 'info',
            'achievement' => 'warning',
            'location' => 'danger',
            'contact' => 'secondary',
        ];

        return $colors[$this->category] ?? 'primary';
    }
}
