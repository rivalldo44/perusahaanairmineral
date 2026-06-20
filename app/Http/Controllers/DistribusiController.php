<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasukPabrik;
use App\Models\BarangMasukVanSales;
use App\Models\BarangKeluarDistribusi;
use App\Models\BarangKeluarPabrik;

class DistribusiController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */
        $tanggal = $request->tanggal ?? now()->format('Y-m-d');

        /*
        |--------------------------------------------------------------------------
        | DATA DISTRIBUSI (BARANG KELUAR VAN SALES) - STATUS BERANGKAT
        |--------------------------------------------------------------------------
        */
        $distribusi = BarangKeluarDistribusi::with('vanSales')
            ->whereDate('created_at', $tanggal)
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal_jam' => $item->jam_keberangkatan,
                    'van_sales'   => $item->vanSales->nama_van_sales ?? '-',
                    'surat_jalan' => $item->surat_jalan,
                    'trip'        => $item->trip,
                    'jumlah'      => $item->jumlah_galon,
                    'status'      => 'Berangkat',
                    'petugas'     => auth()->user()->nama ?? 'System',
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | DATA RETUR VAN SALES (BARANG MASUK VAN SALES) - STATUS SELESAI
        |--------------------------------------------------------------------------
        */
        $retur = BarangMasukVanSales::with('vanSales')
            ->whereDate('created_at', $tanggal)
            ->get()
            ->map(function ($item) {
                // Total retur: jumlah semua galon yang diterima
                $totalRetur = $item->galon_kosong
                            + $item->galon_isi_kembali
                            + $item->galon_rusak
                            + $item->galon_merk_lain;

                return [
                    'tanggal_jam' => $item->jam_masuk,
                    'van_sales'   => $item->vanSales->nama_van_sales ?? '-',
                    'surat_jalan' => $item->surat_jalan,
                    'trip'        => $item->trip,
                    'jumlah'      => $totalRetur,
                    'status'      => 'Selesai',
                    'petugas'     => auth()->user()->nama ?? 'System',
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | GABUNGKAN DAN URUTKAN BERDASARKAN WAKTU
        |--------------------------------------------------------------------------
        */
        $histori = $distribusi->concat($retur)
            ->sortByDesc('tanggal_jam')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | CARD STATISTIK (TETAP)
        |--------------------------------------------------------------------------
        */
        $barangMasuk = BarangMasukPabrik::whereDate('created_at', $tanggal)->sum('jumlah_galon');
        $barangKeluar = BarangKeluarDistribusi::whereDate('created_at', $tanggal)->sum('jumlah_galon');
        $returVanSales = BarangMasukVanSales::whereDate('created_at', $tanggal)->get()->sum(function ($item) {
            return $item->galon_kosong + $item->galon_isi_kembali + $item->galon_rusak + $item->galon_merk_lain;
        });
        $kirimPabrik = BarangKeluarPabrik::whereDate('created_at', $tanggal)->sum('jumlah_galon');

        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */
        return view('admin.distribusi', compact(
            'tanggal',
            'histori',
            'barangMasuk',
            'barangKeluar',
            'returVanSales',
            'kirimPabrik'
        ));
    }
}