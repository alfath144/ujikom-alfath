<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Share extends Model
{
    protected $table = 'shares';
    
    protected $fillable = [
        'user_id',
        'shareable_id',
        'shareable_type',
        'platform'
    ];

    /**
     * Get the user that owns the share.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the shareable model (foto or gallery).
     */
    public function shareable(): MorphTo
    {
        return $this->morphTo();
    }
}