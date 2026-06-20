<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('harga_galon', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->integer('harga');
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('harga_galon');
    }
};