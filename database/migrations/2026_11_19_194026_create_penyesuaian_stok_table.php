<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyesuaian_stok', function (Blueprint $table) {
            $table->id('id_penyesuaian');
            $table->foreignId('id_bahan')->constrained('bahan', 'id_bahan')->restrictOnDelete();
            $table->foreignId('id_manajer')->constrained('users')->restrictOnDelete();
            $table->enum('jenis', ['Rusak', 'Opname']);
            $table->decimal('stok_sebelum', 12, 3);   // dalam satuan asli bahan
            $table->decimal('stok_sesudah', 12, 3);
            $table->decimal('selisih', 12, 3);        // sesudah dikurangi sebelum (minus = berkurang)
            $table->string('alasan', 255);            // wajib diisi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyesuaian_stok');
    }
};