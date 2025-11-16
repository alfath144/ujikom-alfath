<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agenda extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'status',
        'date',
        'time_start',
        'time_end',
        'until_complete',
        'location',
        'image',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(AgendaCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Petugas relationships (for admin/superadmin)
    public function petugasCreator(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'created_by');
    }

    public function petugasUpdater(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'updated_by');
    }

    // Accessors
    public function getCreatorNameAttribute()
    {
        // Try petugas first, then user
        if ($this->petugasCreator) {
            return $this->petugasCreator->username ?? $this->petugasCreator->name;
        }
        return $this->creator ? $this->creator->username : 'Unknown';
    }

    public function getUpdaterNameAttribute()
    {
        // Try petugas first, then user
        if ($this->petugasUpdater) {
            return $this->petugasUpdater->username ?? $this->petugasUpdater->name;
        }
        return $this->updater ? $this->updater->username : null;
    }
    
    public function getLastUpdatedByAttribute()
    {
        return $this->getUpdaterNameAttribute() ?? $this->getCreatorNameAttribute();
    }
    
    public function getLastUpdatedOnAttribute()
    {
        return $this->updated_at->format('F d, Y \a\t g:i A');
    }

    public function getFormattedDateAttribute()
    {
        return $this->date->translatedFormat('d F Y');
    }

    public function getTimeRangeAttribute()
    {
        $timeEnd = $this->until_complete ? 'Until Complete' : substr($this->time_end, 0, 5);
        return substr($this->time_start, 0, 5) . ' - ' . $timeEnd;
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status === 'upcoming' ? 
            '<span class="badge bg-primary">Upcoming</span>' : 
            '<span class="badge bg-secondary">Completed</span>';
    }
}
