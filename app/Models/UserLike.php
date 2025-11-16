<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'target_type',
        'target_id'
    ];

    protected $casts = [
        'target_type' => 'string',
    ];

    /**
     * Get the user that owns the like
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the target (gallery or comment) that is liked
     */
    public function target()
    {
        if ($this->target_type === 'gallery') {
            return $this->belongsTo(Gallery::class, 'target_id', 'id');
        } elseif ($this->target_type === 'comment') {
            return $this->belongsTo(Komentar::class, 'target_id', 'id');
        }
        
        return null;
    }

    /**
     * Scope to filter by target type
     */
    public function scopeByTarget($query, $targetType, $targetId)
    {
        return $query->where('target_type', $targetType)
                    ->where('target_id', $targetId);
    }

    /**
     * Scope to filter by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
