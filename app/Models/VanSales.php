<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VanSales extends Model
{
    protected $table = 'van_sales';

    protected $fillable = [

        'nama_van_sales',
        'nama_driver',
        'no_kendaraan',
        'wilayah',
        'status',

    ];
}