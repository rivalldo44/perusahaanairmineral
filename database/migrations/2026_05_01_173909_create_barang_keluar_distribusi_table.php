<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_keluar_distribusi', function (Blueprint $table) {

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
            | DISTRIBUSI
            |--------------------------------------------------------------------------
            */

            $table->string('surat_jalan');

            $table->string('trip');

            $table->integer('jumlah_galon')
                  ->default(0);

            $table->time('jam_keberangkatan');

            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [

                'Berangkat',
                'Selesai'

            ])->default('Berangkat');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluar_distribusi');
    }
};