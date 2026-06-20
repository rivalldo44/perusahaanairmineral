<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasukVanSales extends Model
{
    protected $table = 'barang_masuk_van_sales';

    protected $fillable = [

        'van_sales_id',

        'barang_keluar_id',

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

    /*
    |--------------------------------------------------------------------------
    | RELASI VAN SALES
    |--------------------------------------------------------------------------
    */

    public function vanSales()
    {
        return $this->belongsTo(
            VanSales::class,
            'van_sales_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI DISTRIBUSI
    |--------------------------------------------------------------------------
    */

    public function distribusi()
    {
        return $this->belongsTo(
            BarangKeluarDistribusi::class,
            'barang_keluar_id'
        );
    }
}