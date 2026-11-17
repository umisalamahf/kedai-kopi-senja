<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bahan', function (Blueprint $t) {
            $t->boolean('aktif')->default(true)->after('harga_diperbarui_pada');
        });
    }

    public function down(): void
    {
        Schema::table('bahan', function (Blueprint $t) {
            $t->dropColumn('aktif');
        });
    }
};