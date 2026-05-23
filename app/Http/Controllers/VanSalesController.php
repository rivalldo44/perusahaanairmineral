<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VanSales;

class VanSalesController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPIL HALAMAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $data = VanSales::latest()->get();

        return view('layout.van_sales', compact('data'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'nama_van_sales' => 'required',
            'nama_driver'   => 'required',
            'no_kendaraan'  => 'required',
            'wilayah'       => 'required',

        ]);

        VanSales::create([

            'nama_van_sales' => $request->nama_van_sales,
            'nama_driver'   => $request->nama_driver,
            'no_kendaraan'  => $request->no_kendaraan,
            'wilayah'       => $request->wilayah,
            'status'        => 'Aktif',

        ]);

        return redirect()
            ->route('vansales')
            ->with('success', 'Van sales berhasil ditambahkan');
    }
}