<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_masuk_pabrik', function (Blueprint $table) {

            $table->id();

            $table->string('no_bp');
            $table->integer('jumlah_galon');

            $table->time('jam_masuk');

            $table->string('staff_pemeriksa');

            $table->string('supplier');

            $table->string('surat_jalan');

            $table->string('status')->default('Diterima');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuk_pabrik');
    }
};