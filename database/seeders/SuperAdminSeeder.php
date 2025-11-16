<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create super admin in users table
        User::updateOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'nama' => 'Super Admin',
                'email' => 'admin@sekolah.com',
                'password' => Hash::make('password'),
                'status' => 'aktif',
                'role' => 'super_admin',
                'admin_request_status' => 'none',
            ]
        );

        // Create super admin in petugas table for admin login
        Petugas::updateOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'nama' => 'Super Admin',
                'username' => 'superadmin',
                'email' => 'admin@sekolah.com',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'status' => 'aktif',
            ]
        );
    }
}
