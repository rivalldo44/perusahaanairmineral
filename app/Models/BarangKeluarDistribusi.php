<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluarDistribusi extends Model
{
    protected $table = 'barang_keluar_distribusi';

    protected $fillable = [

        'van_sales_id',

        'surat_jalan',

        'trip',

        'jumlah_galon',

        'jam_keberangkatan',

        'status',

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
    | RELASI RETUR
    |--------------------------------------------------------------------------
    */

    public function retur()
    {
        return $this->hasOne(
            BarangMasukVanSales::class,
            'barang_keluar_id'
        );
    }
}