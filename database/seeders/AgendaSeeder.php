<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Agenda;
use App\Models\AgendaCategory;
use App\Models\User;
use Carbon\Carbon;

class AgendaSeeder extends Seeder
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

        // Get categories
        $schoolEvents = AgendaCategory::where('name', 'School Events')->first();
        $competitions = AgendaCategory::where('name', 'Competitions')->first();
        $workshops = AgendaCategory::where('name', 'Workshops')->first();
        $ceremonies = AgendaCategory::where('name', 'Ceremonies')->first();

        $agendas = [
            [
                'title' => 'Penerimaan Peserta Didik Baru (PPDB) 2025',
                'description' => 'Pendaftaran siswa baru untuk tahun ajaran 2025/2026. SMKN 4 membuka kesempatan bagi calon siswa yang ingin bergabung dengan berbagai jurusan unggulan. Formulir pendaftaran tersedia online dan offline.',
                'category_id' => $schoolEvents->id,
                'status' => 'upcoming',
                'date' => Carbon::now()->addDays(30),
                'time_start' => '08:00:00',
                'time_end' => '15:00:00',
                'location' => 'SMKN 4 - Ruang Pendaftaran',
                'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80',
                'created_by' => $admin->id
            ],
            [
                'title' => 'Lomba Fotografi Antar Kelas',
                'description' => 'Kompetisi fotografi dengan tema "Kehidupan Sekolah" untuk seluruh siswa SMKN 4. Karya terbaik akan dipamerkan di gallery sekolah dan mendapatkan hadiah menarik.',
                'category_id' => $competitions->id,
                'status' => 'upcoming',
                'date' => Carbon::now()->addDays(15),
                'time_start' => '08:00:00',
                'time_end' => '15:00:00',
                'location' => 'Aula Utama SMKN 4',
                'image' => 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1474&q=80',
                'created_by' => $admin->id
            ],
            [
                'title' => 'Workshop Editing Foto & Video',
                'description' => 'Pelatihan editing menggunakan Adobe Photoshop dan Premiere Pro oleh praktisi profesional. Gratis untuk seluruh siswa yang mendaftar. Terbatas 30 peserta.',
                'category_id' => $workshops->id,
                'status' => 'upcoming',
                'date' => Carbon::now()->addDays(20),
                'time_start' => '13:00:00',
                'time_end' => '16:00:00',
                'location' => 'Lab Multimedia SMKN 4',
                'image' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80',
                'created_by' => $admin->id
            ],
            [
                'title' => 'Upacara Kelulusan Angkatan 2024',
                'description' => 'Upacara wisuda dan pelepasan siswa kelas XII angkatan 2024. Akan dihadiri oleh orang tua, guru, dan tamu undangan. Dokumentasi acara akan dipublikasikan di gallery sekolah.',
                'category_id' => $ceremonies->id,
                'status' => 'completed',
                'date' => Carbon::now()->subDays(45),
                'time_start' => '08:00:00',
                'time_end' => '12:00:00',
                'location' => 'Lapangan SMKN 4',
                'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80',
                'created_by' => $admin->id
            ],
            [
                'title' => 'Pameran Karya Siswa Multimedia',
                'description' => 'Pameran hasil karya fotografi, desain grafis, dan multimedia dari siswa SMKN 4. Terbuka untuk umum dan orang tua siswa. Gratis untuk semua pengunjung.',
                'category_id' => $schoolEvents->id,
                'status' => 'upcoming',
                'date' => Carbon::now()->addDays(40),
                'time_start' => '09:00:00',
                'time_end' => '17:00:00',
                'location' => 'NoirVault Gallery',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80',
                'created_by' => $admin->id
            ],
            [
                'title' => 'Seminar Karir dan Industri Kreatif',
                'description' => 'Seminar tentang peluang karir di industri kreatif dan digital. Pembicara dari berbagai perusahaan terkemuka di bidang fotografi, desain, dan multimedia.',
                'category_id' => $workshops->id,
                'status' => 'upcoming',
                'date' => Carbon::now()->addDays(25),
                'time_start' => '08:00:00',
                'time_end' => '12:00:00',
                'location' => 'Aula Utama SMKN 4',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80',
                'created_by' => $admin->id
            ]
        ];

        foreach ($agendas as $agenda) {
            Agenda::create($agenda);
        }

        $this->command->info('Agendas seeded successfully!');
    }
}
