<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foto', function (Blueprint $table) {
            if (!Schema::hasColumn('foto', 'gallery_id')) {
                $table->foreignId('gallery_id')
                    ->nullable()
                    ->after('file_path')
                    ->constrained('gallery')
                    ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('foto', function (Blueprint $table) {
            if (Schema::hasColumn('foto', 'gallery_id')) {
                $table->dropForeign(['gallery_id']);
                $table->dropColumn('gallery_id');
            }
        });
    }
};


