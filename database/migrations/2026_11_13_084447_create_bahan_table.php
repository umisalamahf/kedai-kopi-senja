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
        Schema::create('bahan', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->foreignId('id_supplier')->nullable()
                    ->constrained('supplier', 'id_supplier')->restrictOnDelete();
            $table->string('nama_bahan', 100)->unique();
            $table->string('satuan', 10);                       // satuan asli: kg, g, liter, ml, pcs
            $table->decimal('faktor_dasar', 12, 3)->default(1); // 1 satuan = berapa satuan dasar
            $table->decimal('stok', 12, 3)->default(0);         // dalam satuan asli
            $table->decimal('batas_minimum', 12, 3)->default(0); // dalam satuan DASAR (g/ml/pcs)   
            $table->decimal('harga_satuan', 12, 2)->default(0); // per satuan asli
            $table->timestamp('harga_diperbarui_pada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan');
    }
};
