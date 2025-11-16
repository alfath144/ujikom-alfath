<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pindahkan semua user dengan role admin atau super_admin ke table petugas_new
        $adminUsers = DB::table('users')
            ->whereIn('role', ['admin', 'super_admin'])
            ->get();

        foreach ($adminUsers as $user) {
            // Cek apakah sudah ada di petugas_new
            $exists = DB::table('petugas_new')
                ->where('email', $user->email)
                ->exists();

            if (!$exists) {
                DB::table('petugas_new')->insert([
                    'nama' => $user->nama,
                    'username' => $user->email, // Gunakan email sebagai username sementara
                    'email' => $user->email,
                    'password' => $user->password,
                    'role' => $user->role,
                    'status' => $user->status ?? 'aktif',
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ]);
            }
        }

        // Hapus user dengan role admin/super_admin dari table users
        DB::table('users')
            ->whereIn('role', ['admin', 'super_admin'])
            ->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu rollback karena data sudah dipindahkan
    }
};
