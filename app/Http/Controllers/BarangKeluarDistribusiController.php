<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\BarangKeluarDistribusi;
use App\Models\Stok;

class BarangKeluarDistribusiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $data = BarangKeluarDistribusi::latest()->get();

        return view(
            'layout.barang_keluar_distribusi',
            compact('data')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DISTRIBUSI
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'surat_jalan'       => 'required',
            'nama_supir'        => 'required',
            'no_bp'             => 'required',
            'trip'              => 'required',

            'jumlah_galon'      => 'required|numeric|min:1',

            'jam_keberangkatan' => 'required',

        ]);

        /*
        |--------------------------------------------------------------------------
        | CEK STOK
        |--------------------------------------------------------------------------
        */

        $stok = Stok::first();

        if (!$stok) {

            return back()->with(
                'error',
                'Data stok tidak ditemukan'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CEK STOK MENCUKUPI
        |--------------------------------------------------------------------------
        */

        if ($stok->galon_isi < $request->jumlah_galon) {

            return back()->with(
                'error',
                'Stok galon isi tidak mencukupi'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN DISTRIBUSI
        |--------------------------------------------------------------------------
        */

        BarangKeluarDistribusi::create([

            'surat_jalan'       => $request->surat_jalan,
            'nama_supir'        => $request->nama_supir,
            'no_bp'             => $request->no_bp,

            'trip'              => $request->trip,

            'jumlah_galon'      => $request->jumlah_galon,

            'jam_keberangkatan' => $request->jam_keberangkatan,

        ]);

        /*
        |--------------------------------------------------------------------------
        | KURANGI STOK
        |--------------------------------------------------------------------------
        */

        $stok->decrement(
            'galon_isi',
            $request->jumlah_galon
        );

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('barang.keluar.distribusi')
            ->with(
                'success',
                'Distribusi berhasil disimpan'
            );
    }
}