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
        Schema::table('komentar', function (Blueprint $table) {
            if (!Schema::hasColumn('komentar', 'gallery_id')) {
                $table->foreignId('gallery_id')->nullable()->after('foto_id')->constrained('gallery')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('komentar', function (Blueprint $table) {
            if (Schema::hasColumn('komentar', 'gallery_id')) {
                $table->dropForeign(['gallery_id']);
                $table->dropColumn('gallery_id');
            }
        });
    }
};
