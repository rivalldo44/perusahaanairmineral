<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluarDistribusi extends Model
{
    protected $table = 'barang_keluar_distribusi';

    protected $fillable = [

        'surat_jalan',
        'nama_supir',
        'no_bp',
        'trip',
        'jumlah_galon',
        'jam_keberangkatan',

    ];
}