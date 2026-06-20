<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangKeluarDistribusi;
use App\Models\Stok;
use App\Models\VanSales;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangKeluarDistribusiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN DISTRIBUSI
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | DATA DISTRIBUSI
        |--------------------------------------------------------------------------
        */

        $distribusi = BarangKeluarDistribusi::with('vanSales')->latest()->get();

        /*
        |--------------------------------------------------------------------------
        | DATA VAN SALES
        |--------------------------------------------------------------------------
        */

        $supir = VanSales::where('status', 'Aktif')->orderBy('nama_driver')->get();

        /*
        |--------------------------------------------------------------------------
        | DATA STOK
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
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view('layout.barang_keluar_distribusi', compact('distribusi', 'supir', 'stok'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DISTRIBUSI (DENGAN VALIDASI TRIP UNIK PER HARI)
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI DASAR
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'van_sales_id'       => 'required',
            'surat_jalan'        => 'required',
            'trip'               => 'required',
            'jumlah_galon'       => 'required|numeric|min:1',
            'jam_keberangkatan'  => 'required',
        ]);

        /*
        |--------------------------------------------------------------------------
        | CEK APAKAH TRIP SUDAH ADA UNTUK VAN SALES YANG SAMA PADA HARI INI
        |--------------------------------------------------------------------------
        */

        $existingTrip = BarangKeluarDistribusi::where('van_sales_id', $request->van_sales_id)
            ->where('trip', $request->trip)
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if ($existingTrip) {
            // Ambil trip tertinggi yang sudah digunakan hari ini
            $maxTrip = BarangKeluarDistribusi::where('van_sales_id', $request->van_sales_id)
                ->whereDate('created_at', now()->toDateString())
                ->max('trip');

            $nextTrip = $maxTrip ? $maxTrip + 1 : 1;

            return back()->with('error', "Van sales ini sudah memiliki trip nomor {$request->trip} pada hari ini. Silakan gunakan trip {$nextTrip}.");
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL & VALIDASI STOK
        |--------------------------------------------------------------------------
        */

        $stok = Stok::first();

        if (!$stok) {
            return back()->with('error', 'Data stok tidak ditemukan');
        }

        if ($stok->galon_isi < $request->jumlah_galon) {
            return back()->with('error', 'Stok galon isi tidak mencukupi');
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN DISTRIBUSI
        |--------------------------------------------------------------------------
        */

        BarangKeluarDistribusi::create([
            'van_sales_id'       => $request->van_sales_id,
            'surat_jalan'        => $request->surat_jalan,
            'trip'               => $request->trip,
            'jumlah_galon'       => $request->jumlah_galon,
            'jam_keberangkatan'  => $request->jam_keberangkatan,
            'status'             => 'Berangkat',
        ]);

        /*
        |--------------------------------------------------------------------------
        | KURANGI STOK
        |--------------------------------------------------------------------------
        */

        $stok->decrement('galon_isi', $request->jumlah_galon);

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()->route('barang.keluar.distribusi')
            ->with('success', 'Distribusi berhasil disimpan');
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK SURAT JALAN
    |--------------------------------------------------------------------------
    */

    public function cetak($id)
    {
        $distribusi = BarangKeluarDistribusi::with('vanSales')->findOrFail($id);
        $pdf = Pdf::loadView('pdf.surat_jalan', compact('distribusi'));
        return $pdf->download('surat-jalan-' . $distribusi->surat_jalan . '.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | PDF LAPORAN HARIAN VAN SALES
    |--------------------------------------------------------------------------
    */

    public function pdfHarian(Request $request)
    {
        $request->validate([
            'van_sales_id' => 'required',
            'tanggal'      => 'required|date',
        ]);

        $vanSales = VanSales::findOrFail($request->van_sales_id);
        $data = BarangKeluarDistribusi::with('vanSales')
            ->where('van_sales_id', $request->van_sales_id)
            ->whereDate('created_at', $request->tanggal)
            ->get();

        $totalGalon = $data->sum('jumlah_galon');

        $pdf = Pdf::loadView('pdf.laporan_harian_vansales', [
            'data'        => $data,
            'vanSales'    => $vanSales,
            'totalGalon'  => $totalGalon,
            'tanggal'     => $request->tanggal,
        ]);

        return $pdf->download('laporan-harian-' . $vanSales->nama_driver . '.pdf');
    }
}