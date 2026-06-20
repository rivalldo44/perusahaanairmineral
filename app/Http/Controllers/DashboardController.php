<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use App\Models\VanSales;

class DashboardController extends Controller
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
        | JIKA STOK BELUM ADA, BUAT DEFAULT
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
        | PERINGATAN STOK MINIM (Galon Isi < 1000)
        |--------------------------------------------------------------------------
        */

        $isStokMinim = $stok->galon_isi < 1000;
        $stokGalon   = $stok->galon_isi;

        /*
        |--------------------------------------------------------------------------
        | TOTAL VAN SALES
        |--------------------------------------------------------------------------
        */

        $totalVanSales = VanSales::count();

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE VIEW
        |--------------------------------------------------------------------------
        */

        return view('layout.dashboard', [
            'galonIsi'        => $stok->galon_isi,
            'galonKosong'     => $stok->galon_kosong,
            'galonRusak'      => $stok->galon_rusak,
            'galonMerekLain'  => $stok->galon_merek_lain,
            'totalVanSales'   => $totalVanSales,
            'isStokMinim'     => $isStokMinim,   // tambahan
            'stokGalon'       => $stokGalon,     // tambahan
        ]);
    }
}