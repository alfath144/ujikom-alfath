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
        Schema::table('foto', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('judul');
            $table->string('file_path')->after('deskripsi');
            $table->foreignId('kategori_id')->after('file_path')->constrained('kategori')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('foto', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn(['deskripsi', 'file_path', 'kategori_id']);
        });
    }
};
