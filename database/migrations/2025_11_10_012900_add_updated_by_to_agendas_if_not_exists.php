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
        // Check if column exists before adding
        if (!Schema::hasColumn('agendas', 'updated_by')) {
            Schema::table('agendas', function (Blueprint $table) {
                // Add updated_by column that can reference both users and petugas_new
                $table->unsignedBigInteger('updated_by')->nullable()->after('image');
            });
        }
        
        // Check if created_by exists
        if (!Schema::hasColumn('agendas', 'created_by')) {
            Schema::table('agendas', function (Blueprint $table) {
                $table->unsignedBigInteger('created_by')->nullable()->after('image');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Don't drop columns in down method to avoid data loss
    }
};
