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
            $table->string('nama')->after('id');
            $table->text('deskripsi')->nullable()->after('nama');
            $table->string('cover_image')->nullable()->after('deskripsi');
            $table->foreignId('user_id')->after('cover_image')->constrained('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gallery', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['nama', 'deskripsi', 'cover_image', 'user_id']);
        });
    }
};
