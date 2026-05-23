<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasukPabrik extends Model
{
    protected $table = 'barang_masuk_pabrik';

    protected $fillable = [

        'no_bp',
        'jumlah_galon',
        'jam_masuk',
        'staff_pemeriksa',
        'supplier',
        'surat_jalan',
        'status'

    ];
}