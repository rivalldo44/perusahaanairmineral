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
        Schema::create('barang_keluar_distribusi', function (Blueprint $table) {

            $table->id();

            $table->string('surat_jalan');
            $table->string('nama_supir');
            $table->string('no_bp');

            $table->string('trip');

            $table->integer('jumlah_galon')->default(0);

            $table->time('jam_keberangkatan');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_keluar_distribusi');
    }
};