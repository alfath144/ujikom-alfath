<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gallery;
use App\Models\Kategori;
use App\Models\User;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a user
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'status' => 'aktif'
            ]);
        }

        // Get categories
        $kategoris = Kategori::all();
        if ($kategoris->isEmpty()) {
            // Create sample categories if none exist
            $kategoris = Kategori::create([
                'nama' => 'General',
                'deskripsi' => 'Kategori umum untuk berbagai jenis foto'
            ]);
        }

        $galleries = [
            [
                'nama' => 'Liburan di Bali',
                'deskripsi' => 'Koleksi foto indah dari perjalanan liburan di Pulau Dewata',
                'kategori_id' => $kategoris->first()->id ?? 1,
                'user_id' => $user->id
            ],
            [
                'nama' => 'Kuliner Nusantara',
                'deskripsi' => 'Foto-foto makanan tradisional Indonesia yang lezat',
                'kategori_id' => $kategoris->first()->id ?? 1,
                'user_id' => $user->id
            ],
            [
                'nama' => 'Street Photography Jakarta',
                'deskripsi' => 'Kehidupan sehari-hari di ibukota dalam lensa kamera',
                'kategori_id' => $kategoris->first()->id ?? 1,
                'user_id' => $user->id
            ],
            [
                'nama' => 'Alam Indonesia',
                'deskripsi' => 'Keindahan alam Indonesia dari Sabang sampai Merauke',
                'kategori_id' => $kategoris->first()->id ?? 1,
                'user_id' => $user->id
            ],
            [
                'nama' => 'Arsitektur Modern',
                'deskripsi' => 'Bangunan-bangunan modern dan kontemporer di Indonesia',
                'kategori_id' => $kategoris->first()->id ?? 1,
                'user_id' => $user->id
            ]
        ];

        foreach ($galleries as $galleryData) {
            Gallery::create($galleryData);
        }
    }
} 