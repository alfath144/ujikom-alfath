<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery', function (Blueprint $table) {
            if (!Schema::hasColumn('gallery', 'kategori_id')) {
                $table->foreignId('kategori_id')
                    ->nullable()
                    ->after('cover_image')
                    ->constrained('kategori')
                    ->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gallery', function (Blueprint $table) {
            if (Schema::hasColumn('gallery', 'kategori_id')) {
                $table->dropForeign(['kategori_id']);
                $table->dropColumn('kategori_id');
            }
        });
    }
};


