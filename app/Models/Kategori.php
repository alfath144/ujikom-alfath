<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    
    protected $fillable = [
        'nama',
        'deskripsi',
        'created_at',
        'updated_at'
    ];

    // Relasi dengan Foto
    public function fotos()
    {
        return $this->hasMany(Foto::class);
    }

    // Relasi dengan Gallery
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}
