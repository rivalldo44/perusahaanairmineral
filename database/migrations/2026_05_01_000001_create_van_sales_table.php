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
        Schema::create('van_sales', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | DATA VAN SALES
            |--------------------------------------------------------------------------
            */

            $table->string('nama_van_sales');

            $table->string('nama_driver');

            $table->string('no_kendaraan')
                  ->unique();

            $table->string('wilayah');

            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [

                'Aktif',
                'Perjalanan',
                'Nonaktif'

            ])->default('Aktif');

            /*
            |--------------------------------------------------------------------------
            | KETERANGAN
            |--------------------------------------------------------------------------
            */

            $table->text('keterangan')
                  ->nullable();

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMP
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('van_sales');
    }
};