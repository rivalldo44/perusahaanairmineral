<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasukVanSales;
use App\Models\Stok;
use App\Models\VanSales;

class BarangMasukVanSalesController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $data = BarangMasukVanSales::latest()->get();

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA VAN SALES
        |--------------------------------------------------------------------------
        */

        $vansales = VanSales::orderBy('nama_van_sales')->get();

        return view(
            'layout.barang_masuk_vansales',
            compact('data', 'vansales')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA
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

            'van_sales_id'        => 'required',

            'nama_supir'          => 'required',
            'no_bp'               => 'required',

            'surat_jalan'         => 'required',
            'trip'                => 'required',

            'galon_kosong'        => 'nullable|numeric',
            'galon_isi'           => 'nullable|numeric',
            'galon_rusak'         => 'nullable|numeric',
            'galon_merek_lain'    => 'nullable|numeric',

            'gratis'              => 'nullable|numeric',
            'terjual'             => 'nullable|numeric',

            'jam_masuk'           => 'required',

        ]);

        /*
        |--------------------------------------------------------------------------
        | SIMPAN RETUR
        |--------------------------------------------------------------------------
        */

        BarangMasukVanSales::create([

            'van_sales_id'       => $request->van_sales_id,

            'nama_supir'         => $request->nama_supir,
            'no_bp'              => $request->no_bp,

            'surat_jalan'        => $request->surat_jalan,
            'trip'               => $request->trip,

            'galon_kosong'       => $request->galon_kosong ?? 0,
            'galon_isi'          => $request->galon_isi ?? 0,
            'galon_rusak'        => $request->galon_rusak ?? 0,
            'galon_merek_lain'   => $request->galon_merek_lain ?? 0,

            'gratis'             => $request->gratis ?? 0,
            'terjual'            => $request->terjual ?? 0,

            'jam_masuk'          => $request->jam_masuk,

        ]);

        /*
        |--------------------------------------------------------------------------
        | AMBIL STOK
        |--------------------------------------------------------------------------
        */

        $stok = Stok::first();

        /*
        |--------------------------------------------------------------------------
        | JIKA STOK BELUM ADA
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
        | UPDATE STOK
        |--------------------------------------------------------------------------
        */

        $stok->increment(
            'galon_isi',
            $request->galon_isi ?? 0
        );

        $stok->increment(
            'galon_kosong',
            $request->galon_kosong ?? 0
        );

        $stok->increment(
            'galon_rusak',
            $request->galon_rusak ?? 0
        );

        $stok->increment(
            'galon_merek_lain',
            $request->galon_merek_lain ?? 0
        );

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('barang.masuk.vansales')
            ->with('success', 'Retur van sales berhasil disimpan');
    }
}