<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemakaian_bahan', function (Blueprint $table) {
            $table->id('id_pemakaian');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('bahan', 'id_bahan')->restrictOnDelete();
            $table->decimal('jumlah_dasar', 14, 3);   // bahan terpakai dalam satuan dasar (g, ml, pcs)
            $table->timestamps();

            $table->unique(['id_pesanan', 'id_bahan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemakaian_bahan');
    }
};