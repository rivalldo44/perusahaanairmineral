<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluarPabrik extends Model
{
    protected $fillable = [
        'surat_jalan',
        'no_bp',
        'nama_supir',
        'jumlah_galon',
        'galon_rusak',
        'galon_merek_lain',
        'jam_pengiriman',
        'staff_gudang',
    ];
}