<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use App\Models\BarangMasukPabrik;

class StokController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA STOK
        |--------------------------------------------------------------------------
        */

        $stok = Stok::first();

        /*
        |--------------------------------------------------------------------------
        | JIKA DATA STOK BELUM ADA
        |--------------------------------------------------------------------------
        */

        if (!$stok) {

            $stok = Stok::create([

                'galon_isi'         => 0,
                'galon_kosong'      => 0,
                'galon_rusak'       => 0,
                'galon_merek_lain'  => 0,

            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | HISTORI BARANG MASUK
        |--------------------------------------------------------------------------
        */

        $barangMasuk = BarangMasukPabrik::latest()->get();

        /*
        |--------------------------------------------------------------------------
        | KIRIM KE VIEW
        |--------------------------------------------------------------------------
        */

        return view('layout.stok', [

            'galonIsi'        => $stok->galon_isi,
            'galonKosong'     => $stok->galon_kosong,
            'galonRusak'      => $stok->galon_rusak,
            'galonMerekLain'  => $stok->galon_merek_lain,
            'barangMasuk'     => $barangMasuk,

        ]);
    }
}