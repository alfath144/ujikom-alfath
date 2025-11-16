<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AgendaCategory;
use App\Models\User;

class AgendaCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first admin/superadmin/petugas user
        $admin = User::whereIn('role', ['admin', 'superadmin', 'petugas'])->first();
        
        if (!$admin) {
            // If no admin, use first user
            $admin = User::first();
            if (!$admin) {
                $this->command->error('No users found in database. Please create a user first.');
                return;
            }
        }

        $categories = [
            [
                'name' => 'School Events',
                'description' => 'General school events and celebrations',
                'created_by' => $admin->id
            ],
            [
                'name' => 'Competitions',
                'description' => 'Academic and non-academic competitions',
                'created_by' => $admin->id
            ],
            [
                'name' => 'Meetings',
                'description' => 'Staff meetings, parent-teacher conferences, etc.',
                'created_by' => $admin->id
            ],
            [
                'name' => 'Workshops',
                'description' => 'Training sessions and skill-building workshops',
                'created_by' => $admin->id
            ],
            [
                'name' => 'Extracurricular',
                'description' => 'Club activities and extracurricular events',
                'created_by' => $admin->id
            ],
            [
                'name' => 'Ceremonies',
                'description' => 'Graduation, award ceremonies, and formal events',
                'created_by' => $admin->id
            ]
        ];

        foreach ($categories as $category) {
            AgendaCategory::create($category);
        }

        $this->command->info('Agenda categories seeded successfully!');
    }
}
