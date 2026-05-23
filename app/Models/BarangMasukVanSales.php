<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasukVanSales extends Model
{
    protected $table = 'barang_masuk_van_sales';

    protected $fillable = [

        'nama_supir',
        'no_bp',
        'surat_jalan',
        'trip',

        'galon_kosong',
        'galon_isi_kembali',
        'galon_rusak',
        'galon_merk_lain',

        'gratis',
        'terjual',

        'jam_masuk',

    ];
}