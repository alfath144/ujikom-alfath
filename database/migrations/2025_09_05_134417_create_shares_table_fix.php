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
        Schema::create('shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->morphs('shareable'); // shareable_id and shareable_type (foto or gallery)
            $table->string('platform')->nullable(); // facebook, twitter, whatsapp, etc.
            $table->timestamps();
            
            // Allow multiple shares per user per item (different platforms)
            $table->index(['user_id', 'shareable_id', 'shareable_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shares');
    }
};
