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
        Schema::table('reports', function (Blueprint $table) {
            // Add polymorphic fields for content reports
            $table->string('reportable_type')->nullable()->after('comment_id');
            $table->unsignedBigInteger('reportable_id')->nullable()->after('reportable_type');
            
            // Add index for polymorphic relationship
            $table->index(['reportable_type', 'reportable_id']);
            
            // Make comment_id nullable since we now have polymorphic relationship
            $table->unsignedBigInteger('comment_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Drop polymorphic fields
            $table->dropIndex(['reportable_type', 'reportable_id']);
            $table->dropColumn(['reportable_type', 'reportable_id']);
            
            // Revert comment_id to not nullable
            $table->unsignedBigInteger('comment_id')->nullable(false)->change();
        });
    }
};
