<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('contents')) {
            Schema::create('contents', function (Blueprint $table) {
                $table->id();
                $table->string('type'); // 'photo' or 'gallery'
                $table->string('status')->default('pending'); // pending|published|rejected
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('file_path')->nullable();
                $table->json('gallery_files')->nullable();
                $table->string('cover_image')->nullable();
                $table->unsignedBigInteger('kategori_id')->nullable();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->timestamps();

                // Indexes
                $table->index(['type', 'status']);
                $table->index(['user_id']);
            });
        }
    }

    public function down(): void
    {
        // Do not drop automatically to avoid data loss in prod
        // Schema::dropIfExists('contents');
    }
};


