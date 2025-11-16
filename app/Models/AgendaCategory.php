<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgendaCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'created_by'
    ];

    // Relationships
    public function agendas(): HasMany
    {
        return $this->hasMany(Agenda::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accessors
    public function getCreatorNameAttribute()
    {
        return $this->creator ? $this->creator->username : 'Unknown';
    }

    public function getAgendasCountAttribute()
    {
        return $this->agendas()->count();
    }
}
