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
        Schema::create('resep', function (Blueprint $table) {
            $table->id('id_resep');
            $table->foreignId('id_menu')->constrained('menu', 'id_menu')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('bahan', 'id_bahan')->restrictOnDelete();
            $table->decimal('takaran', 12, 3);
            $table->timestamps();

            $table->unique(['id_menu', 'id_bahan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resep');
    }
};