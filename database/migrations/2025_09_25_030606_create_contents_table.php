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
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'photo' or 'gallery'
            $table->string('status')->default('pending'); // 'pending', 'published', 'rejected'
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable(); // For single photo
            $table->json('gallery_files')->nullable(); // For multiple photos in gallery
            $table->string('cover_image')->nullable(); // Cover image for gallery
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('approved_by')->nullable(); // Admin who approved
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            // Foreign key constraints will be added later
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('approved_by')->references('id')->on('petugas')->onDelete('set null');
            
            $table->index(['status', 'type']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};