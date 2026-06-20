<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('barang_masuk_van_sales', function (Blueprint $table) {
            $table->date('tanggal')->nullable()->after('jam_masuk');
        });
    }
    public function down()
    {
        Schema::table('barang_masuk_van_sales', function (Blueprint $table) {
            $table->dropColumn('tanggal');
        });
    }
};