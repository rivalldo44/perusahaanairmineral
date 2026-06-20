<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_keluar_pabriks', function (Blueprint $table) {

            $table->id();

            $table->string('surat_jalan');

            $table->string('no_bp');

            $table->string('nama_supir');

            $table->integer('jumlah_galon');

            $table->integer('galon_rusak')->default(0); // tambahan

            $table->integer('galon_merek_lain')->default(0); // tambahan

            $table->time('jam_pengiriman');

            $table->string('staff_gudang');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluar_pabriks');
    }
};