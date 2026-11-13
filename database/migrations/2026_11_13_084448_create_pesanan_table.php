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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_pelanggan')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('id_kasir')->nullable()->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('nomor_meja');
            $table->enum('metode_pembayaran', ['Tunai', 'QRIS']);
            $table->string('sumber_pesanan', 20);                 // contoh: Kasir / APK
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('service_charge', 12, 2)->default(0);
            $table->decimal('pajak', 12, 2)->default(0);
            $table->decimal('biaya_tambahan', 12, 2)->default(0); // service + pajak
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->enum('status', ['Baru', 'Diproses', 'Selesai', 'Dibatalkan'])->default('Baru');
            $table->dateTime('tanggal');
            $table->timestamps();

            $table->index('tanggal');
            $table->index(['id_pelanggan', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};