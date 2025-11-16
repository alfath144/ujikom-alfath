<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Ensure demo user exists
        \App\Models\User::firstOrCreate(
            ['email' => 'user@smkn4.com'],
            [
                'nama' => 'User Demo',
                'password' => bcrypt('user123'),
                'status' => 'aktif',
                'role' => 'user',
                'admin_request_status' => 'none',
            ]
        );

        $this->call([
            SuperAdminSeeder::class,
        ]);
    }
}
