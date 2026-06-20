<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VanSales;
use App\Models\BarangKeluarDistribusi;
use App\Models\BarangMasukVanSales; // <-- Tambahkan ini
use Barryvdh\DomPDF\Facade\Pdf;

class VanSalesController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN VAN SALES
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
            'nama_driver'    => 'required',
            'no_kendaraan'   => 'required',
            'wilayah'        => 'required',
        ]);

        VanSales::create([
            'nama_van_sales' => $request->nama_van_sales,
            'nama_driver'    => $request->nama_driver,
            'no_kendaraan'   => $request->no_kendaraan,
            'wilayah'        => $request->wilayah,
            'status'         => 'Aktif',
        ]);

        return redirect()->route('vansales')->with('success', 'Van Sales berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_van_sales' => 'required',
            'nama_driver'    => 'required',
            'no_kendaraan'   => 'required',
            'wilayah'        => 'required',
            'status'         => 'required',
        ]);

        $vanSales = VanSales::findOrFail($id);
        $vanSales->update([
            'nama_van_sales' => $request->nama_van_sales,
            'nama_driver'    => $request->nama_driver,
            'no_kendaraan'   => $request->no_kendaraan,
            'wilayah'        => $request->wilayah,
            'status'         => $request->status,
        ]);

        return redirect()->route('vansales')->with('success', 'Data van sales berhasil diupdate');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $vanSales = VanSales::findOrFail($id);
        $vanSales->delete();
        return redirect()->route('vansales')->with('success', 'Data van sales berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | CETAK PDF LAPORAN
    |--------------------------------------------------------------------------
    */

    public function laporan(Request $request)
    {
        $request->validate([
            'van_sales_id' => 'required|exists:van_sales,id',
            'tanggal'      => 'required|date',
        ]);

        $vanSales = VanSales::findOrFail($request->van_sales_id);

        // Data distribusi (barang keluar)
        $distribusi = BarangKeluarDistribusi::where('van_sales_id', $request->van_sales_id)
                        ->whereDate('created_at', $request->tanggal)
                        ->latest()
                        ->get();

        $totalDistribusiGalon = $distribusi->sum('jumlah_galon');

        // Data retur (barang masuk)
        $returData = BarangMasukVanSales::where('van_sales_id', $request->van_sales_id)
                        ->whereDate('created_at', $request->tanggal)
                        ->get();

        $retur = [
            'galon_kosong'      => $returData->sum('galon_kosong'),
            'galon_isi_kembali' => $returData->sum('galon_isi_kembali'),
            'galon_rusak'       => $returData->sum('galon_rusak'),
            'galon_merk_lain'   => $returData->sum('galon_merk_lain'),
            'gratis'            => $returData->sum('gratis'),
            'terjual'           => $returData->sum('terjual'),
        ];

        $pdf = Pdf::loadView('pdf.laporan_vansales', [
            'distribusi'   => $distribusi,
            'driver'       => $vanSales->nama_driver,
            'vansales'     => $vanSales->nama_van_sales,
            'tanggal'      => $request->tanggal,
            'totalDistribusiGalon' => $totalDistribusiGalon,
            'retur'        => $retur,
        ]);

        return $pdf->download('laporan-vansales-' . $vanSales->nama_driver . '.pdf');
    }
}