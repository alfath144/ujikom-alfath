<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus semua data petugas yang ada
        Petugas::truncate();
        
        // Buat hanya 1 admin yang mengelola semua tugas
        Petugas::create([
            'nama' => 'Administrator SMKN 4',
            'username' => 'admin',
            'email' => 'admin@smkn4.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'status' => 'aktif'
        ]);
        
        echo "Admin berhasil dibuat!\n";
        echo "Username: admin\n";
        echo "Email: admin@smkn4.com\n";
        echo "Password: admin123\n";
    }
} 