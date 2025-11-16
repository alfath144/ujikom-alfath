<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'comment_id',
        'reportable_type',
        'reportable_id',
        'reporter_user_id',
        'reason',
        'details',
        'status',
    ];

    public function komentar()
    {
        return $this->belongsTo(Komentar::class, 'comment_id');
    }

    public function reportable()
    {
        return $this->morphTo();
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_user_id');
    }
}


