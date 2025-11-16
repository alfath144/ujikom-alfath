<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Landscape',
                'deskripsi' => 'Foto pemandangan alam, gunung, laut, dan keindahan alam lainnya'
            ],
            [
                'nama' => 'Portrait',
                'deskripsi' => 'Foto potret manusia dengan berbagai ekspresi dan karakter'
            ],
            [
                'nama' => 'Street Photography',
                'deskripsi' => 'Foto kehidupan sehari-hari di jalanan dan perkotaan'
            ],
            [
                'nama' => 'Macro',
                'deskripsi' => 'Foto close-up objek kecil dengan detail yang menakjubkan'
            ],
            [
                'nama' => 'Architecture',
                'deskripsi' => 'Foto bangunan, struktur, dan arsitektur yang menarik'
            ],
            [
                'nama' => 'Nature',
                'deskripsi' => 'Foto flora dan fauna, kehidupan liar, dan keindahan alam'
            ]
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
} 