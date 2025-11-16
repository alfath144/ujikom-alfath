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
        Schema::table('information_sections', function (Blueprint $table) {
            // Location fields
            $table->string('address', 255)->nullable()->after('content');
            $table->text('map_embed')->nullable()->after('address');
            
            // Contact fields (shared with location)
            $table->string('phone_number', 50)->nullable()->after('map_embed');
            $table->string('email', 100)->nullable()->after('phone_number');
            
            // Social media links (for contact category)
            $table->string('instagram', 100)->nullable()->after('email');
            $table->string('tiktok', 100)->nullable()->after('instagram');
            $table->string('youtube', 100)->nullable()->after('tiktok');
            $table->string('telegram', 100)->nullable()->after('youtube');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('information_sections', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'map_embed',
                'phone_number',
                'email',
                'instagram',
                'tiktok',
                'youtube',
                'telegram'
            ]);
        });
    }
};
