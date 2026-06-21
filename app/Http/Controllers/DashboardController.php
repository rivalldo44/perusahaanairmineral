<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluarDistribusi;
use App\Models\Stok;
use App\Models\VanSales;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ---- STOK ----
        $stok = Stok::first();
        if (!$stok) {
            $stok = Stok::create([
                'galon_isi'         => 0,
                'galon_kosong'      => 0,
                'galon_rusak'       => 0,
                'galon_merek_lain'  => 0,
            ]);
        }
        $isStokMinim = $stok->galon_isi < 1000;

        // ---- TOTAL VAN SALES ----
        $totalVanSales = VanSales::count();

        // ---- RIWAYAT DISTRIBUSI HARI INI ----
        $today = Carbon::today();
        $riwayatHariIni = BarangKeluarDistribusi::with('vanSales')
            ->whereDate('created_at', $today)
            ->orderBy('jam_keberangkatan', 'desc')
            ->get();

        // ---- NOTIFIKASI (status != Selesai && >= 3 jam sejak created_at) ----
        $now = Carbon::now();
        $notifikasi = BarangKeluarDistribusi::with('vanSales')
            ->whereDate('created_at', $today)
            ->where('status', '!=', 'Selesai')
            ->get()
            ->filter(function ($item) use ($now) {
                return $now->diffInHours($item->created_at) >= 3;
            });

        return view('layout.dashboard', [
            'galonIsi'         => $stok->galon_isi,
            'galonKosong'      => $stok->galon_kosong,
            'galonRusak'       => $stok->galon_rusak,
            'galonMerekLain'   => $stok->galon_merek_lain,
            'totalVanSales'    => $totalVanSales,
            'isStokMinim'      => $isStokMinim,
            'stokGalon'        => $stok->galon_isi,
            'riwayatHariIni'   => $riwayatHariIni,
            'notifikasi'       => $notifikasi,
        ]);
    }
}