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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            
            // Nama Kategori (Contoh: "Pasar Tradisional", "Kuliner Malam")
            $table->string('name');
            
            // Slug untuk URL yang rapi (Contoh: "pasar-tradisional")
            // 'unique' agar tidak ada URL ganda
            $table->string('slug')->unique();
            
            // Deskripsi singkat kategori (Boleh kosong)
            $table->text('description')->nullable();
            
            // Menyimpan nama file icon/marker peta (Boleh kosong)
            // Contoh: "marker-pasar.png"
            $table->string('icon')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};