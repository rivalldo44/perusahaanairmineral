<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run migrations.
     */
    public function up(): void
    {
        Schema::create('stoks', function (Blueprint $table) {

            $table->id();

            // stok utama
            $table->integer('galon_isi')->default(0);

            $table->integer('galon_kosong')->default(0);

            $table->integer('galon_rusak')->default(0);

            $table->integer('galon_merek_lain')->default(0);

            $table->timestamps();

        });
    }

    /**
     * Reverse migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stoks');
    }
};