<?php

namespace App\Http\Controllers;

use App\Models\BarangMasukVanSales;
use App\Models\HargaGalon;
use Illuminate\Http\Request;

class LaporanVanSalesController extends Controller
{
    /**
     * Menampilkan halaman laporan penjualan galon van sales per hari.
     * Rumus: Total Penjualan = (kosong + merek_lain) * harga_setting + terjual * 40000
     */
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $hargaGalon = HargaGalon::where('tanggal', $tanggal)->first();
        $harga = $hargaGalon ? $hargaGalon->harga : 20000; // default Rp20.000

        // Proses konfirmasi harga (POST)
        if ($request->isMethod('post') && $request->has('harga_galon')) {
            $hargaBaru = (int) $request->harga_galon;
            HargaGalon::updateOrCreate(
                ['tanggal' => $tanggal],
                ['harga' => $hargaBaru]
            );
            return redirect()->route('laporan.van-sales', ['tanggal' => $tanggal])
                ->with('success', "Harga galon ditetapkan Rp " . number_format($hargaBaru, 0, ',', '.'));
        }

        // Ambil data retur van sales berdasarkan tanggal (created_at)
        $rekap = BarangMasukVanSales::with('vanSales')
            ->whereDate('created_at', $tanggal)
            ->get()
            ->groupBy('van_sales_id');

        $dataRekap = [];
        $totalKosong = $totalIsi = $totalMerekLain = $totalGratis = $totalRusak = $totalTerjual = 0;
        $totalQty = 0;
        $grandTotal = 0;

        foreach ($rekap as $vanSalesId => $items) {
            $van = $items->first()->vanSales;
            if (!$van) continue;

            $kosong    = $items->sum('galon_kosong');
            $isi       = $items->sum('galon_isi_kembali');
            $merekLain = $items->sum('galon_merk_lain');
            $gratis    = $items->sum('gratis');
            $rusak     = $items->sum('galon_rusak');
            $terjual   = $items->sum('terjual');

            // Qty Penjualan (hanya untuk info, tidak digunakan dalam perhitungan total penjualan)
            $qty = $kosong + $merekLain - $gratis;
            if ($qty < 0) $qty = 0;

            // PERHITUNGAN TOTAL PENJUALAN SESUAI PERMINTAAN:
            // (galon kosong + galon merek lain) * harga_setting + (terjual * 40000)
            $totalPenjualan = (($kosong + $merekLain) * $harga) + ($terjual * 40000);

            // Akumulasi total
            $totalKosong    += $kosong;
            $totalIsi       += $isi;
            $totalMerekLain += $merekLain;
            $totalGratis    += $gratis;
            $totalRusak     += $rusak;
            $totalTerjual   += $terjual;
            $totalQty       += $qty;
            $grandTotal     += $totalPenjualan;

            $dataRekap[] = (object) [
                'nama_van_sales' => $van->nama_van_sales,
                'kosong'         => $kosong,
                'isi'            => $isi,
                'merek_lain'     => $merekLain,
                'gratis'         => $gratis,
                'rusak'          => $rusak,
                'terjual'        => $terjual,
                'qty'            => $qty,
                'total_penjualan' => $totalPenjualan,
            ];
        }

        return view('admin.laporan_van_sales', compact(
            'tanggal', 'harga', 'dataRekap',
            'totalKosong', 'totalIsi', 'totalMerekLain',
            'totalGratis', 'totalRusak', 'totalTerjual', 'totalQty', 'grandTotal'
        ));
    }

    /**
     * Export laporan ke Excel (HTML format - .xls)
     * Rumus sama: (kosong + merek_lain) * harga_setting + terjual * 40000
     */
    public function export(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $hargaGalon = HargaGalon::where('tanggal', $tanggal)->first();
        $harga = $hargaGalon ? $hargaGalon->harga : 20000;

        $rekap = BarangMasukVanSales::with('vanSales')
            ->whereDate('created_at', $tanggal)
            ->get()
            ->groupBy('van_sales_id');

        $dataRekap = [];
        $totalKosong = $totalIsi = $totalMerekLain = $totalGratis = $totalRusak = $totalTerjual = 0;
        $totalQty = 0;
        $grandTotal = 0;

        foreach ($rekap as $vanSalesId => $items) {
            $van = $items->first()->vanSales;
            if (!$van) continue;

            $kosong    = $items->sum('galon_kosong');
            $isi       = $items->sum('galon_isi_kembali');
            $merekLain = $items->sum('galon_merk_lain');
            $gratis    = $items->sum('gratis');
            $rusak     = $items->sum('galon_rusak');
            $terjual   = $items->sum('terjual');

            $qty = $kosong + $merekLain - $gratis;
            if ($qty < 0) $qty = 0;
            $totalPenjualan = (($kosong + $merekLain) * $harga) + ($terjual * 40000);

            $totalKosong    += $kosong;
            $totalIsi       += $isi;
            $totalMerekLain += $merekLain;
            $totalGratis    += $gratis;
            $totalRusak     += $rusak;
            $totalTerjual   += $terjual;
            $totalQty       += $qty;
            $grandTotal     += $totalPenjualan;

            $dataRekap[] = (object) [
                'nama_van_sales' => $van->nama_van_sales,
                'kosong'         => $kosong,
                'isi'            => $isi,
                'merek_lain'     => $merekLain,
                'gratis'         => $gratis,
                'rusak'          => $rusak,
                'terjual'        => $terjual,
                'qty'            => $qty,
                'total'          => $totalPenjualan,
            ];
        }

        // Buat konten HTML untuk Excel
        $html = '
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan Penjualan Galon</title>
            <style>
                body { font-family: Arial, sans-serif; font-size: 12pt; margin: 20px; }
                .title { font-size: 16pt; font-weight: bold; text-align: center; margin-bottom: 10px; }
                .subtitle { text-align: center; margin-bottom: 5px; }
                .summary { margin-top: 20px; margin-bottom: 20px; border-collapse: collapse; width: 100%; }
                .summary td, .summary th { border: 1px solid #ddd; padding: 6px; }
                .summary th { background-color: #f2f2f2; }
                table.data { border-collapse: collapse; width: 100%; margin-top: 20px; }
                table.data th, table.data td { border: 1px solid #000; padding: 8px; }
                table.data th { background-color: #d9e1f2; font-weight: bold; text-align: center; }
                table.data td { text-align: right; }
                table.data td:first-child { text-align: left; }
                .total-row { background-color: #e6f2ff; font-weight: bold; }
                .footer { margin-top: 30px; text-align: right; font-size: 10pt; }
            </style>
        </head>
        <body>
            <div class="title">LAPORAN PENJUALAN GALON VAN SALES</div>
            <div class="subtitle">Periode: ' . date('d/m/Y', strtotime($tanggal)) . '</div>
            <div class="subtitle">Harga per Galon: Rp ' . number_format($harga, 0, ',', '.') . '</div>
            <div class="subtitle">*Untuk Pelanggan Baru (Terjual) menggunakan harga Rp 40.000</div>

            <table class="summary">
                <tr>
                    <th>Total Kosong Kembali</th><td>' . number_format($totalKosong) . '</td>
                    <th>Total Isi Kembali</th><td>' . number_format($totalIsi) . '</td>
                    <th>Total Merek Lain</th><td>' . number_format($totalMerekLain) . '</td>
                </tr>
                <tr>
                    <th>Total Gratis</th><td>' . number_format($totalGratis) . '</td>
                    <th>Total Rusak</th><td>' . number_format($totalRusak) . '</td>
                    <th>Total Terjual</th><td>' . number_format($totalTerjual) . '</td>
                </tr>
                <tr>
                    <th>Total Qty Penjualan*</th><td>' . number_format($totalQty) . '</th>
                    <th>Grand Total</th><td>Rp ' . number_format($grandTotal, 0, ',', '.') . '</th>
                    <th></th>
                </tr>
            </table>

            <table class="data">
                <thead>
                    <tr>
                        <th>Van Sales</th>
                        <th>Kosong Kembali</th>
                        <th>Isi Kembali</th>
                        <th>Merek Lain</th>
                        <th>Gratis</th>
                        <th>Rusak</th>
                        <th>Terjual (Rp40rb)</th>
                        <th>Qty Penjualan</th>
                        <th>Total Penjualan (Rp)</th>
                    </tr>
                </thead>
                <tbody>';
        
        foreach ($dataRekap as $item) {
            $html .= '
                    <tr>
                        <td>' . htmlspecialchars($item->nama_van_sales) . '</td>
                        <td>' . number_format($item->kosong) . '</td>
                        <td>' . number_format($item->isi) . '</td>
                        <td>' . number_format($item->merek_lain) . '</td>
                        <td>' . number_format($item->gratis) . '</td>
                        <td>' . number_format($item->rusak) . '</td>
                        <td>' . number_format($item->terjual) . '</td>
                        <td>' . number_format($item->qty) . '</td>
                        <td>Rp ' . number_format($item->total, 0, ',', '.') . '</td>
                    </tr>';
        }
        
        $html .= '
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <th>TOTAL</th>
                        <th>' . number_format($totalKosong) . '</th>
                        <th>' . number_format($totalIsi) . '</th>
                        <th>' . number_format($totalMerekLain) . '</th>
                        <th>' . number_format($totalGratis) . '</th>
                        <th>' . number_format($totalRusak) . '</th>
                        <th>' . number_format($totalTerjual) . '</th>
                        <th>' . number_format($totalQty) . '</th>
                        <th>Rp ' . number_format($grandTotal, 0, ',', '.') . '</th>
                    </tr>
                </tfoot>
            </table>

            <div class="footer">
                Dicetak pada: ' . now()->format('d/m/Y H:i:s') . '
            </div>
        </body>
        </html>';
        
        $filename = 'Laporan_Penjualan_Galon_' . $tanggal . '.xls';
        return response($html, 200)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'max-age=0');
    }
}