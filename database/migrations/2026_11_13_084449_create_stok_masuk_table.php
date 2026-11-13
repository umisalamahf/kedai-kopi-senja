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
        Schema::create('stok_masuk', function (Blueprint $table) {
            $table->id('id_stok_masuk');
            $table->foreignId('id_bahan')->constrained('bahan', 'id_bahan')->restrictOnDelete();
            $table->foreignId('id_manajer')->constrained('users')->restrictOnDelete();
            $table->decimal('jumlah', 12, 3);   // dalam satuan asli bahan
            $table->date('tanggal');    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_masuk');
    }
};