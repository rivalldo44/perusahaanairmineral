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

            /*
            |--------------------------------------------------------------------------
            | RELASI VAN SALES
            |--------------------------------------------------------------------------
            */

            $table->foreignId('van_sales_id')
                  ->constrained('van_sales')
                  ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | RELASI DISTRIBUSI
            |--------------------------------------------------------------------------
            */

            $table->foreignId('barang_keluar_id')
                  ->constrained('barang_keluar_distribusi')
                  ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | RETUR
            |--------------------------------------------------------------------------
            */

            $table->string('surat_jalan');

            $table->string('trip');

            $table->integer('galon_kosong')
                  ->default(0);

            $table->integer('galon_isi_kembali')
                  ->default(0);

            $table->integer('galon_rusak')
                  ->default(0);

            $table->integer('galon_merk_lain')
                  ->default(0);

            /*
            |--------------------------------------------------------------------------
            | PENJUALAN
            |--------------------------------------------------------------------------
            */

            $table->integer('gratis')
                  ->default(0);

            $table->integer('terjual')
                  ->default(0);

            /*
            |--------------------------------------------------------------------------
            | JAM KEMBALI
            |--------------------------------------------------------------------------
            */

            $table->time('jam_masuk');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuk_van_sales');
    }
};