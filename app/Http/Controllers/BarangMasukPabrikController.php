<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasukPabrik;
use App\Models\Stok;

class BarangMasukPabrikController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPIL HALAMAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $barangMasuk = BarangMasukPabrik::latest()->get();

        return view(
            'layout.barang_masuk_pabrik',
            compact('barangMasuk')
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

            'no_bp'           => 'required',
            'jumlah_galon'    => 'required|integer|min:1',
            'jam_masuk'       => 'required',
            'staff_pemeriksa' => 'required',
            'supplier'        => 'required',
            'surat_jalan'     => 'required',

        ], [

            'no_bp.required'           => 'Nomor polisi wajib diisi',

            'jumlah_galon.required'    => 'Jumlah galon wajib diisi',
            'jumlah_galon.integer'     => 'Jumlah galon harus berupa angka',
            'jumlah_galon.min'         => 'Jumlah galon minimal 1',

            'jam_masuk.required'       => 'Jam masuk wajib diisi',

            'staff_pemeriksa.required' => 'Staff pemeriksa wajib diisi',

            'supplier.required'        => 'Supplier wajib diisi',

            'surat_jalan.required'     => 'Surat jalan wajib diisi',

        ]);

        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA BARANG MASUK
        |--------------------------------------------------------------------------
        */

        BarangMasukPabrik::create([

            'no_bp'           => $request->no_bp,

            'jumlah_galon'    => $request->jumlah_galon,

            'jam_masuk'       => $request->jam_masuk,

            'staff_pemeriksa' => $request->staff_pemeriksa,

            'supplier'        => $request->supplier,

            'surat_jalan'     => $request->surat_jalan,

            'status'          => 'Diterima',

        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE STOK GALON ISI
        |--------------------------------------------------------------------------
        */

        $stok = Stok::first();

        if (!$stok) {

            $stok = Stok::create([

                'galon_isi'         => 0,
                'galon_kosong'      => 0,
                'galon_rusak'       => 0,
                'galon_merek_lain'  => 0,

            ]);
        }

        $stok->update([

            'galon_isi' => $stok->galon_isi + $request->jumlah_galon

        ]);

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('barang.masuk.pabrik')
            ->with(
                'success',
                'Barang masuk berhasil disimpan & stok galon isi bertambah'
            );
    }
}