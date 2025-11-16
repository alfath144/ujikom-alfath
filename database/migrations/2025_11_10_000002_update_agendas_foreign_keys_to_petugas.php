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
        // First, delete all existing agendas to avoid foreign key conflicts
        DB::table('agendas')->truncate();
        
        Schema::table('agendas', function (Blueprint $table) {
            // Drop existing foreign keys
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
            
            // Drop the columns
            $table->dropColumn(['created_by', 'updated_by']);
        });
        
        Schema::table('agendas', function (Blueprint $table) {
            // Add back with reference to petugas_new table
            $table->foreignId('created_by')->after('image')->constrained('petugas_new')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->after('created_by')->constrained('petugas_new')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agendas', function (Blueprint $table) {
            // Drop petugas foreign keys
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
            
            // Drop the columns
            $table->dropColumn(['created_by', 'updated_by']);
        });
        
        Schema::table('agendas', function (Blueprint $table) {
            // Add back with reference to users table
            $table->foreignId('created_by')->after('image')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->after('created_by')->constrained('users')->onDelete('set null');
        });
    }
};
