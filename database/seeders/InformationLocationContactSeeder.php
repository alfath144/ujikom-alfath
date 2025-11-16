<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\InformationSection;
use App\Models\Petugas;

class InformationLocationContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first admin/superadmin for created_by
        $admin = Petugas::first();
        
        if (!$admin) {
            $this->command->error('No admin found. Please create an admin first.');
            return;
        }

        // Location Entry
        InformationSection::create([
            'category' => 'location',
            'title' => 'SMKN 4 Bandung Campus Location',
            'content' => '', // Empty content for location
            'address' => 'Jl. Kliningan No. 6, Buah Batu, Bandung, West Java 40264, Indonesia',
            'map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.798820532598!2d107.63258931477474!3d-6.933605695009324!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e7b5b5b5b5b5%3A0x5b5b5b5b5b5b5b5b!2sSMKN%204%20Bandung!5e0!3m2!1sen!2sid!4v1234567890" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>',
            'phone_number' => '+62 22 7301677',
            'email' => 'info@smkn4bandung.sch.id',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Contact Entry
        InformationSection::create([
            'category' => 'contact',
            'title' => 'Official School Contact',
            'content' => '', // Empty content for contact
            'phone_number' => '+62 22 7301677',
            'email' => 'contact@smkn4bandung.sch.id',
            'instagram' => 'https://instagram.com/smkn4bandung',
            'tiktok' => 'https://tiktok.com/@smkn4bandung',
            'youtube' => 'https://youtube.com/@smkn4bandung',
            'telegram' => 'https://t.me/smkn4bandung',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Location and Contact information seeded successfully!');
    }
}
