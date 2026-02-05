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
        Schema::create('places', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel 'categories'
            // onDelete('cascade') artinya jika Kategori dihapus, semua Tempat di dalamnya ikut terhapus
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');

            // Data Utama Tempat
            $table->string('name'); // Nama Tempat (Pasar Baru, Nasi Goreng A, dll)
            $table->text('description')->nullable(); // Deskripsi lengkap
            $table->text('address')->nullable(); // Alamat lengkap

            // KOORDINAT PETA (PENTING)
            // Menggunakan decimal(10, 8) untuk akurasi GPS tinggi
            $table->decimal('latitude', 10, 8); 
            $table->decimal('longitude', 11, 8);

            // Data Tambahan
            $table->string('opening_hours')->nullable(); // Contoh: "08:00 - 17:00"
            $table->string('image')->nullable(); // Path foto tempat (misal: places/foto1.jpg)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};