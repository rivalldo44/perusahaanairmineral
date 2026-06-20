<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VanSales;
use App\Models\Stok;
use App\Models\BarangKeluarDistribusi;

class AdminDashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | STOK TERBARU
        |--------------------------------------------------------------------------
        */

        $stok = Stok::latest()->first();

        /*
        |--------------------------------------------------------------------------
        | DATA STOK
        |--------------------------------------------------------------------------
        */

        $galonIsi       = $stok->galon_isi ?? 0;
        $galonKosong    = $stok->galon_kosong ?? 0;
        $galonRusak     = $stok->galon_rusak ?? 0;
        $galonMerekLain = $stok->galon_merek_lain ?? 0;

        /*
        |--------------------------------------------------------------------------
        | PERINGATAN STOK MINIM (Galon Isi < 1000)
        |--------------------------------------------------------------------------
        */

        $isStokMinim = $galonIsi < 1000;
        $stokGalon   = $galonIsi; // untuk ditampilkan di pesan

        /*
        |--------------------------------------------------------------------------
        | TOTAL VAN SALES
        |--------------------------------------------------------------------------
        */

        $totalVanSales = VanSales::count();

        /*
        |--------------------------------------------------------------------------
        | TOTAL STAFF
        |--------------------------------------------------------------------------
        */

        $totalStaff = User::where('role', 'staff')->count();

        /*
        |--------------------------------------------------------------------------
        | DISTRIBUSI HARI INI
        |--------------------------------------------------------------------------
        */

        $distribusiHariIni = BarangKeluarDistribusi::whereDate('created_at', now()->toDateString())->count();

        /*
        |--------------------------------------------------------------------------
        | DATA VAN SALES TERBARU
        |--------------------------------------------------------------------------
        */

        $vanSales = VanSales::latest()->take(10)->get();

        /*
        |--------------------------------------------------------------------------
        | DATA STAFF TERBARU
        |--------------------------------------------------------------------------
        */

        $staff = User::where('role', 'staff')
                    ->latest()
                    ->take(10)
                    ->get();

        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            'stok',
            'galonIsi',
            'galonKosong',
            'galonRusak',
            'galonMerekLain',
            'isStokMinim',
            'stokGalon',
            'totalVanSales',
            'totalStaff',
            'distribusiHariIni',
            'vanSales',
            'staff'
        ));
    }
}