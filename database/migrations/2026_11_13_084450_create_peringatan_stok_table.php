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
        Schema::create('peringatan_stok', function (Blueprint $table) {
            $table->id('id_peringatan');
            $table->foreignId('id_bahan')->constrained('bahan', 'id_bahan')->cascadeOnDelete();
            $table->string('pesan', 255);
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peringatan_stok');
    }
};