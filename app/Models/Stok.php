<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    protected $fillable = [

        'galon_isi',
        'galon_kosong',
        'galon_rusak',
        'galon_merek_lain',

    ];
}