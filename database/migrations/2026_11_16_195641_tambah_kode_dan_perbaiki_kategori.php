<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bahan', function (Blueprint $t) {
            $t->string('kode', 20)->nullable()->unique()->after('id_bahan');
        });

        Schema::table('menu', function (Blueprint $t) {
            $t->string('kode', 20)->nullable()->unique()->after('id_menu');
            $t->string('kategori', 20)->default('Minuman')->change();
        });
    }

    public function down(): void
    {
        Schema::table('bahan', function (Blueprint $t) {
            $t->dropColumn('kode');
        });

        Schema::table('menu', function (Blueprint $t) {
            $t->dropColumn('kode');
            $t->string('kategori', 20)->default('Kopi')->change();
        });
    }
};