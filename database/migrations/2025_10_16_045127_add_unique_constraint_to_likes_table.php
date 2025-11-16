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
        // Add unique constraint to prevent duplicate likes
        Schema::table('likes', function (Blueprint $table) {
            // Remove duplicates first
            DB::statement('
                DELETE l1 FROM likes l1
                INNER JOIN likes l2 
                WHERE l1.id > l2.id 
                AND l1.user_id = l2.user_id 
                AND l1.likeable_id = l2.likeable_id 
                AND l1.likeable_type = l2.likeable_type
            ');
            
            // Add unique constraint
            $table->unique(['user_id', 'likeable_id', 'likeable_type'], 'unique_user_like');
        });
        
        // Same for bookmarks
        Schema::table('bookmarks', function (Blueprint $table) {
            // Remove duplicates first
            DB::statement('
                DELETE b1 FROM bookmarks b1
                INNER JOIN bookmarks b2 
                WHERE b1.id > b2.id 
                AND b1.user_id = b2.user_id 
                AND b1.bookmarkable_id = b2.bookmarkable_id 
                AND b1.bookmarkable_type = b2.bookmarkable_type
            ');
            
            // Add unique constraint
            $table->unique(['user_id', 'bookmarkable_id', 'bookmarkable_type'], 'unique_user_bookmark');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('likes', function (Blueprint $table) {
            //
        });
    }
};
