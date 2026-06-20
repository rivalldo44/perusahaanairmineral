<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaGalon extends Model
{
    protected $table = 'harga_galon';
    protected $fillable = ['tanggal', 'harga'];
}