<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('petugas', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('petugas', 'nama')) {
                $table->string('nama')->after('id');
            }
            if (!Schema::hasColumn('petugas', 'role')) {
                $table->enum('role', ['admin', 'petugas'])->default('petugas')->after('password');
            }
            if (!Schema::hasColumn('petugas', 'status')) {
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('role');
            }
            if (!Schema::hasColumn('petugas', 'remember_token')) {
                $table->rememberToken();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('petugas', function (Blueprint $table) {
            $table->dropColumn(['nama', 'role', 'status', 'remember_token']);
        });
    }
};
