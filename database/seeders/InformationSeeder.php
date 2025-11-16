<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InformationSection;
use App\Models\User;

class InformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first admin user as creator (try Petugas first, then User table)
        $admin = \App\Models\Petugas::first();
        
        if (!$admin) {
            $admin = User::where('role', 'admin')->first();
        }
        
        if (!$admin) {
            $admin = User::where('role', 'super_admin')->first();
        }
        
        if (!$admin) {
            // Just use any user as fallback
            $admin = User::first();
        }
        
        if (!$admin) {
            echo "No users found. Please create at least one user first.\n";
            return;
        }

        $sections = [
            // School Profile
            [
                'category' => 'profile',
                'title' => 'Welcome to SMKN 4 Bogor',
                'content' => 'SMKN 4 Bogor is a leading vocational high school in Bogor, Indonesia, committed to providing quality education and preparing students for successful careers in various industries. Established in 1965, we have a proud tradition of excellence in technical and vocational education. Our state-of-the-art facilities and experienced faculty ensure that students receive hands-on training that meets industry standards.',
                'created_by' => $admin->id,
            ],
            [
                'category' => 'profile',
                'title' => 'Our Vision & Mission',
                'content' => '<strong>Vision:</strong> To be a center of excellence in vocational education that produces skilled, innovative, and competitive graduates.<br><br><strong>Mission:</strong><ul><li>Provide quality vocational education aligned with industry needs</li><li>Foster creativity, innovation, and entrepreneurial spirit</li><li>Build strong partnerships with industry and community</li><li>Develop character and professional ethics</li></ul>',
                'created_by' => $admin->id,
            ],
            
            // Majors
            [
                'category' => 'majors',
                'title' => 'Software Engineering (RPL)',
                'content' => 'The Software Engineering program prepares students to become professional software developers. Students learn programming languages, database management, web development, mobile app development, and software project management. Our graduates are ready to work as programmers, web developers, mobile developers, or start their own tech businesses.',
                'created_by' => $admin->id,
            ],
            [
                'category' => 'majors',
                'title' => 'Computer Network Engineering (TKJ)',
                'content' => 'The Computer Network Engineering program focuses on network infrastructure, system administration, cybersecurity, and cloud computing. Students gain practical skills in designing, implementing, and maintaining computer networks. Graduates can work as network administrators, system engineers, IT support specialists, or cybersecurity analysts.',
                'created_by' => $admin->id,
            ],
            [
                'category' => 'majors',
                'title' => 'Multimedia (MM)',
                'content' => 'The Multimedia program develops students\' creative and technical skills in digital media production. Students learn graphic design, video editing, animation, photography, and interactive media. Our multimedia lab is equipped with professional-grade software and hardware. Graduates can pursue careers as graphic designers, video editors, animators, or digital content creators.',
                'created_by' => $admin->id,
            ],
            
            // Extracurricular
            [
                'category' => 'extracurricular',
                'title' => 'Robotics Club',
                'content' => 'The Robotics Club provides students with hands-on experience in building and programming robots. Members participate in regional and national robotics competitions, learning teamwork, problem-solving, and engineering skills. Activities include Arduino programming, sensor integration, and mechanical design.',
                'created_by' => $admin->id,
            ],
            [
                'category' => 'extracurricular',
                'title' => 'Photography & Videography Club',
                'content' => 'Students passionate about visual storytelling can join our Photography & Videography Club. Members learn advanced camera techniques, composition, lighting, post-processing, and video editing. The club regularly organizes photo walks, exhibitions, and produces videos for school events.',
                'created_by' => $admin->id,
            ],
            [
                'category' => 'extracurricular',
                'title' => 'Game Development Club',
                'content' => 'The Game Development Club brings together students interested in creating video games. Members learn game design principles, programming with Unity or Unreal Engine, 3D modeling, and game art. The club participates in game jams and develops projects that showcase student creativity and technical skills.',
                'created_by' => $admin->id,
            ],
            
            // Achievements
            [
                'category' => 'achievement',
                'title' => 'National Skills Competition 2024 - Gold Medal',
                'content' => 'Our Software Engineering students won Gold Medal in the National Skills Competition (LKS) 2024 in the Web Technologies category. This achievement demonstrates the quality of our training and the dedication of our students and instructors.',
                'created_by' => $admin->id,
            ],
            [
                'category' => 'achievement',
                'title' => 'Best Vocational School in West Java 2024',
                'content' => 'SMKN 4 Bogor was awarded the title of Best Vocational School in West Java 2024 by the Provincial Education Department. This recognition is based on academic performance, industry partnerships, graduate employment rates, and facility quality.',
                'created_by' => $admin->id,
            ],
            [
                'category' => 'achievement',
                'title' => 'International Robotics Competition - Bronze Medal',
                'content' => 'Our Robotics Club represented Indonesia in the International Robotics Competition 2024 in Singapore and secured a Bronze Medal. The team competed against schools from 15 countries, showcasing their technical skills and innovative robot design.',
                'created_by' => $admin->id,
            ],
            
            // Location & Contact
            [
                'category' => 'location_contact',
                'title' => 'Visit Our Campus',
                'content' => '<strong>Address:</strong><br>Jl. Raya Tajur, Kp. Buntar RT.02/RW.08, Muara Sari, Kec. Bogor Sel., Kota Bogor, Jawa Barat 16137<br><br><strong>Contact Information:</strong><br>Phone: (0251) 8324252<br>Email: info@smkn4bogor.sch.id<br>Website: www.smkn4bogor.sch.id<br><br><strong>Office Hours:</strong><br>Monday - Friday: 07:00 - 16:00<br>Saturday: 07:00 - 12:00<br>Sunday & Holidays: Closed',
                'created_by' => $admin->id,
            ],
            [
                'category' => 'location_contact',
                'title' => 'How to Reach Us',
                'content' => '<strong>Public Transportation:</strong><br>- Angkot 03 (Red): Terminal Baranangsiang - Tajur<br>- Angkot 09 (Yellow): Bubulak - Tajur<br>- Bus Transpakuan: Baranangsiang - Cilebut route<br><br><strong>Private Vehicle:</strong><br>From Bogor city center, head south on Jl. Raya Tajur for approximately 15 minutes. Our school is located on the right side of the road before the Tajur traffic light.<br><br>Parking is available for visitors.',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($sections as $section) {
            InformationSection::create($section);
        }

        echo "Information sections seeded successfully!\n";
    }
}
