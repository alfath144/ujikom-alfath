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
        // Get existing foreign key constraints
        $foreignKeys = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'komentar' 
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        // Drop existing foreign keys
        foreach ($foreignKeys as $fk) {
            DB::statement("ALTER TABLE komentar DROP FOREIGN KEY {$fk->CONSTRAINT_NAME}");
        }

        // Fix foto_id column type to match foto table
        DB::statement("ALTER TABLE komentar MODIFY foto_id int(11) NULL");

        // Add proper foreign key constraints with cascade delete
        DB::statement("ALTER TABLE komentar ADD CONSTRAINT komentar_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
        DB::statement("ALTER TABLE komentar ADD CONSTRAINT komentar_foto_id_foreign FOREIGN KEY (foto_id) REFERENCES foto(id) ON DELETE CASCADE");
        DB::statement("ALTER TABLE komentar ADD CONSTRAINT komentar_gallery_id_foreign FOREIGN KEY (gallery_id) REFERENCES gallery(id) ON DELETE CASCADE");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key constraints
        DB::statement("ALTER TABLE komentar DROP FOREIGN KEY komentar_user_id_foreign");
        DB::statement("ALTER TABLE komentar DROP FOREIGN KEY komentar_foto_id_foreign");
        DB::statement("ALTER TABLE komentar DROP FOREIGN KEY komentar_gallery_id_foreign");
        
        // Restore foto_id column type
        DB::statement("ALTER TABLE komentar MODIFY foto_id bigint(20) unsigned NULL");
    }
};
