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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand')->default('Toyota'); // Merek otomatis Toyota
            $table->string('name'); // Nama Mobil (misal: Fortuner)
            $table->enum('type', ['SUV', 'MPV', 'SEDAN', 'HATCHBACK', 'KOMERSIAL']); // Pilihan Tipe
            $table->decimal('price', 15, 2); // Harga
            $table->text('description'); // Deskripsi
            $table->string('image')->nullable(); // Foto Mobil
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
