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
        Schema::table('gallery', function (Blueprint $table) {
            // Add role and username_uploader columns if they don't exist
            if (!Schema::hasColumn('gallery', 'role')) {
                $table->string('role')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('gallery', 'username_uploader')) {
                $table->string('username_uploader')->nullable()->after('role');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gallery', function (Blueprint $table) {
            if (Schema::hasColumn('gallery', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('gallery', 'username_uploader')) {
                $table->dropColumn('username_uploader');
            }
        });
    }
};
