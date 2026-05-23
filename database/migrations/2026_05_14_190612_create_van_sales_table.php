<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('van_sales', function (Blueprint $table) {

            $table->id();

            $table->string('nama_van_sales');

            $table->string('nama_driver');

            $table->string('no_kendaraan');

            $table->string('wilayah');

            $table->enum('status', [
                'Aktif',
                'Perjalanan',
                'Nonaktif'
            ])->default('Aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('van_sales');
    }
};