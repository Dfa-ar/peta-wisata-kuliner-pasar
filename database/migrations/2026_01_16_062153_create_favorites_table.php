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
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel 'users' (Siapa yang memfavoritkan)
            // onDelete('cascade') -> Jika User dihapus, daftar favoritnya ikut terhapus otomatis
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Relasi ke tabel 'places' (Tempat yang difavoritkan)
            // onDelete('cascade') -> Jika Tempat dihapus, data favorit terkait tempat ini hilang
            $table->foreignId('place_id')->constrained('places')->onDelete('cascade');
            
            $table->timestamps();
            
            // MENCEGAH DUPLIKASI
            // Kita membuat kombinasi user_id dan place_id menjadi unik.
            // Artinya: User A tidak bisa memfavoritkan Tempat B dua kali.
            $table->unique(['user_id', 'place_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};