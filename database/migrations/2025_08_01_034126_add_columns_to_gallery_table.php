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
            $table->integer('user_id')->unsigned()->after('cover_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gallery', function (Blueprint $table) {
            $table->dropColumn(['nama', 'deskripsi', 'cover_image', 'user_id']);
        });
    }
};
