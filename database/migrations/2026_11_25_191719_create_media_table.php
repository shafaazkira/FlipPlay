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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            
            // TAMBAHAN KOLOM UNTUK FLIPPLAY
            $table->string('title')->unique(); // Judul media, unik (tidak boleh sama)
            $table->string('type');            // Contoh: Anime, Drama, Manga
            $table->string('genre');           // Contoh: Action, Romance
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};