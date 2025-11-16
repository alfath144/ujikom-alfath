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
            // Drop the newly added 'name' column if it exists
            if (Schema::hasColumn('petugas_new', 'name')) {
                $table->dropColumn('name');
            }
        });
        
        // Rename 'nama' to 'name'
        Schema::table('petugas_new', function (Blueprint $table) {
            if (Schema::hasColumn('petugas_new', 'nama')) {
                $table->renameColumn('nama', 'name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rename 'name' back to 'nama'
        Schema::table('petugas_new', function (Blueprint $table) {
            if (Schema::hasColumn('petugas_new', 'name')) {
                $table->renameColumn('name', 'nama');
            }
        });
    }
};
