<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create regular users
        $users = [
            [
                'name' => 'John Doe',
                'username' => 'johndoe',
                'email' => 'john@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'status' => 'aktif',
            ],
            [
                'name' => 'Jane Smith',
                'username' => 'janesmith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'status' => 'aktif',
            ],
            [
                'name' => 'Mike Johnson',
                'username' => 'mikejohnson',
                'email' => 'mike@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'status' => 'aktif',
            ],
            [
                'name' => 'Sarah Williams',
                'username' => 'sarahwilliams',
                'email' => 'sarah@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'status' => 'aktif',
            ],
            [
                'name' => 'David Brown',
                'username' => 'davidbrown',
                'email' => 'david@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'status' => 'aktif',
            ],
        ];

        foreach ($users as $userData) {
            // Check if user already exists
            $existingUser = User::where('email', $userData['email'])
                ->orWhere('username', $userData['username'])
                ->first();
            
            if (!$existingUser) {
                User::create($userData);
                echo "✓ User {$userData['username']} created\n";
            } else {
                echo "- User {$userData['username']} already exists\n";
            }
        }
    }
}
