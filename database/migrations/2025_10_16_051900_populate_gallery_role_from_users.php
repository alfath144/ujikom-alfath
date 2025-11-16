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
        // Update existing gallery records with role and username from users table
        DB::statement("
            UPDATE gallery g
            INNER JOIN users u ON g.user_id = u.id
            SET g.role = u.role,
                g.username_uploader = u.username
            WHERE g.role IS NULL OR g.username_uploader IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this data migration
    }
};
