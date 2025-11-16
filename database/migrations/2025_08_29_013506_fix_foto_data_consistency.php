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
        // Perbaiki data foto yang tidak konsisten
        $fotos = DB::table('foto')->get();
        
        foreach ($fotos as $foto) {
            if ($foto->file_path && !$foto->file) {
                // Jika file_path ada tapi file kosong, ambil nama file dari file_path
                $fileName = basename($foto->file_path);
                DB::table('foto')
                    ->where('id', $foto->id)
                    ->update(['file' => $fileName]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak ada rollback yang diperlukan untuk data fix
    }
};
