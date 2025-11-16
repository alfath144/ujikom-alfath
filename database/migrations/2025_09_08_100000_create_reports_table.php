<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reports')) {
            Schema::create('reports', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('comment_id');
                $table->unsignedBigInteger('reporter_user_id')->nullable();
                $table->string('reason', 100);
                $table->text('details')->nullable();
                $table->enum('status', ['pending', 'resolved', 'rejected'])->default('pending');
                $table->timestamps();

                $table->index('comment_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};


