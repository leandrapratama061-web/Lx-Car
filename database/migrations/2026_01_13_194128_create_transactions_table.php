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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code'); // Kode unik invoice
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa pembeli
            $table->foreignId('car_id')->constrained()->onDelete('cascade'); // Mobil apa
            $table->string('status')->default('PENDING'); // PENDING, LUNAS, BATAL
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
