<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangKeluarPabrik;
use App\Models\Stok;

class BarangKeluarPabrikController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN INDEX (TAMPILKAN FORM + RIWAYAT)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        // Ambil semua riwayat pengiriman ke pabrik (terbaru di atas)
        $data = BarangKeluarPabrik::latest()->get();

        // Ambil stok gudang (asumsi hanya 1 record stok utama)
        $stok = Stok::first();

        // Jika belum ada stok, buat default
        if (!$stok) {
            $stok = Stok::create([
                'galon_isi'         => 0,
                'galon_kosong'      => 0,
                'galon_rusak'       => 0,
                'galon_merek_lain'  => 0,
            ]);
        }

        return view('layout.barang_keluar_pabrik', compact('data', 'stok'));
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES SIMPAN PENGIRIMAN KE PABRIK
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        // 1. VALIDASI INPUT (termasuk galon rusak dan merek lain)
        $request->validate([
            'surat_jalan'       => 'required|string',
            'no_bp'             => 'required|string',
            'nama_supir'        => 'required|string',
            'jumlah_galon'      => 'required|numeric|min:1',
            'galon_rusak'       => 'nullable|numeric|min:0',
            'galon_merek_lain'  => 'nullable|numeric|min:0',
            'jam_pengiriman'    => 'required',
            'staff_gudang'      => 'required|string',
        ]);

        // 2. AMBIL DATA STOK GUDANG
        $stok = Stok::first();

        if (!$stok) {
            return back()->with('error', 'Data stok tidak ditemukan.');
        }

        // Default 0 jika tidak diisi
        $galonRusak     = $request->galon_rusak ?? 0;
        $galonMerekLain = $request->galon_merek_lain ?? 0;

        // 3. CEK KECUKUPAN STOK
        if ($stok->galon_kosong < $request->jumlah_galon) {
            return back()->with('error', 'Stok galon kosong tidak mencukupi.');
        }
        if ($stok->galon_rusak < $galonRusak) {
            return back()->with('error', 'Stok galon rusak tidak mencukupi.');
        }
        if ($stok->galon_merek_lain < $galonMerekLain) {
            return back()->with('error', 'Stok galon merek lain tidak mencukupi.');
        }

        // 4. SIMPAN DATA PENGIRIMAN (termasuk galon rusak & merek lain)
        BarangKeluarPabrik::create([
            'surat_jalan'       => $request->surat_jalan,
            'no_bp'             => $request->no_bp,
            'nama_supir'        => $request->nama_supir,
            'jumlah_galon'      => $request->jumlah_galon,
            'galon_rusak'       => $galonRusak,
            'galon_merek_lain'  => $galonMerekLain,
            'jam_pengiriman'    => $request->jam_pengiriman,
            'staff_gudang'      => $request->staff_gudang,
        ]);

        // 5. KURANGI STOK (galon kosong, rusak, merek lain)
        $stok->decrement('galon_kosong', $request->jumlah_galon);
        $stok->decrement('galon_rusak', $galonRusak);
        $stok->decrement('galon_merek_lain', $galonMerekLain);

        // 6. REDIRECT DENGAN PESAN SUKSES
        return redirect()
            ->route('barang.keluar.pabrik')
            ->with('success', 'Pengiriman ke pabrik berhasil disimpan dan stok diperbarui.');
    }
}