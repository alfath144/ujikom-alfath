<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, modify the ENUM to add 'location' and 'contact', remove 'location_contact'
        DB::statement("ALTER TABLE information_sections MODIFY COLUMN category ENUM('profile', 'majors', 'extracurricular', 'achievement', 'location_contact', 'location', 'contact') NOT NULL");
        
        // Update existing location_contact records to location
        DB::table('information_sections')
            ->where('category', 'location_contact')
            ->update(['category' => 'location']);
        
        // Finally, remove 'location_contact' from ENUM
        DB::statement("ALTER TABLE information_sections MODIFY COLUMN category ENUM('profile', 'majors', 'extracurricular', 'achievement', 'location', 'contact') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back location_contact to ENUM
        DB::statement("ALTER TABLE information_sections MODIFY COLUMN category ENUM('profile', 'majors', 'extracurricular', 'achievement', 'location_contact', 'location', 'contact') NOT NULL");
        
        // Revert location and contact back to location_contact
        DB::table('information_sections')
            ->whereIn('category', ['location', 'contact'])
            ->update(['category' => 'location_contact']);
        
        // Remove 'location' and 'contact' from ENUM
        DB::statement("ALTER TABLE information_sections MODIFY COLUMN category ENUM('profile', 'majors', 'extracurricular', 'achievement', 'location_contact') NOT NULL");
    }
};
