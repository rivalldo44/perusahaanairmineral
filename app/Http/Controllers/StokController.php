<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use App\Models\BarangMasukPabrik;

class StokController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN STOK UNTUK STAFF
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $stok = Stok::first();

        if (!$stok) {
            $stok = Stok::create([
                'galon_isi'         => 0,
                'galon_kosong'      => 0,
                'galon_rusak'       => 0,
                'galon_merek_lain'  => 0,
            ]);
        }

        $barangMasuk = BarangMasukPabrik::latest()->get();

        return view('layout.stok', [
            'galonIsi'        => $stok->galon_isi,
            'galonKosong'     => $stok->galon_kosong,
            'galonRusak'      => $stok->galon_rusak,
            'galonMerekLain'  => $stok->galon_merek_lain,
            'barangMasuk'     => $barangMasuk,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN STOK UNTUK ADMIN (DENGAN SIDEBAR & HEADER ADMIN)
    |--------------------------------------------------------------------------
    */
    public function adminIndex()
    {
        // Ambil data stok (sama seperti method index)
        $stok = Stok::first();

        if (!$stok) {
            $stok = Stok::create([
                'galon_isi'         => 0,
                'galon_kosong'      => 0,
                'galon_rusak'       => 0,
                'galon_merek_lain'  => 0,
            ]);
        }

        // Ambil riwayat barang masuk (sama)
        $barangMasuk = BarangMasukPabrik::latest()->get();

        // Tampilkan view khusus admin (tanpa layout, menggunakan sidebar admin sendiri)
        return view('admin.stok', [
            'galonIsi'        => $stok->galon_isi,
            'galonKosong'     => $stok->galon_kosong,
            'galonRusak'      => $stok->galon_rusak,
            'galonMerekLain'  => $stok->galon_merek_lain,
            'barangMasuk'     => $barangMasuk,
        ]);
    }
}