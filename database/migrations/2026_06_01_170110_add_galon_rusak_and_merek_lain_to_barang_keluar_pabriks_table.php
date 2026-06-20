<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang_keluar_pabriks', function (Blueprint $table) {
            $table->integer('galon_rusak')->default(0)->after('jumlah_galon');
            $table->integer('galon_merek_lain')->default(0)->after('galon_rusak');
        });
    }

    public function down(): void
    {
        Schema::table('barang_keluar_pabriks', function (Blueprint $table) {
            $table->dropColumn(['galon_rusak', 'galon_merek_lain']);
        });
    }
};