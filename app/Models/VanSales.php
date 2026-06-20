<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VanSales extends Model
{
    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'van_sales';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'nama_van_sales',
        'nama_driver',
        'no_kendaraan',
        'wilayah',
        'status',
        'keterangan',

    ];

    /*
    |--------------------------------------------------------------------------
    | DISTRIBUSI BARANG KELUAR
    |--------------------------------------------------------------------------
    */

    public function distribusi()
    {
        return $this->hasMany(
            BarangKeluarDistribusi::class,
            'van_sales_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RETUR VAN SALES
    |--------------------------------------------------------------------------
    */

    public function retur()
    {
        return $this->hasMany(
            BarangMasukVanSales::class,
            'van_sales_id'
        );
    }
}