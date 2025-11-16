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
        Schema::table('petugas_new', function (Blueprint $table) {
            // Modify the role enum to include super_admin
            $table->enum('role', ['super_admin', 'admin', 'petugas'])->default('admin')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('petugas_new', function (Blueprint $table) {
            // Revert back to original enum
            $table->enum('role', ['admin', 'petugas'])->default('admin')->change();
        });
    }
};