<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_masuk_van_sales', function (Blueprint $table) {

            $table->id();

            $table->string('nama_supir');
            $table->string('no_bp');
            $table->string('surat_jalan');

            $table->string('trip');

            $table->integer('galon_kosong')->default(0);
            $table->integer('galon_isi_kembali')->default(0);
            $table->integer('galon_rusak')->default(0);
            $table->integer('galon_merk_lain')->default(0);

            $table->integer('gratis')->default(0);
            $table->integer('terjual')->default(0);

            $table->time('jam_masuk');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuk_van_sales');
    }
};