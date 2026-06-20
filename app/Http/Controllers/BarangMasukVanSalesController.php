<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasukVanSales;
use App\Models\BarangKeluarDistribusi;
use App\Models\Stok;
use App\Models\VanSales;

class BarangMasukVanSalesController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN BARANG MASUK VAN SALES
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $data = BarangMasukVanSales::with(['vanSales', 'distribusi'])
            ->latest()
            ->get();

        $vansales = VanSales::orderBy('nama_van_sales')->get();

        $distribusi = BarangKeluarDistribusi::with('vanSales')
            ->where('status', 'Berangkat')
            ->latest()
            ->get();

        return view('layout.barang_masuk_vansales', compact('data', 'vansales', 'distribusi'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN RETUR VAN SALES
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        // 1. Validasi dasar
        $request->validate([
            'van_sales_id'      => 'required|exists:van_sales,id',
            'barang_keluar_id'  => 'required|exists:barang_keluar_distribusi,id',
            'surat_jalan'       => 'required|string',
            'trip'              => 'required|string',
            'galon_kosong'      => 'nullable|numeric|min:0',
            'galon_isi_kembali' => 'nullable|numeric|min:0',
            'galon_rusak'       => 'nullable|numeric|min:0',
            'galon_merk_lain'   => 'nullable|numeric|min:0',
            'gratis'            => 'nullable|numeric|min:0',
            'terjual'           => 'nullable|numeric|min:0',
            'jam_masuk'         => 'required',
        ]);

        // 2. Ambil data distribusi yang akan diretur
        $distribusi = BarangKeluarDistribusi::findOrFail($request->barang_keluar_id);

        // 3. Cek apakah distribusi ini sudah pernah diretur
        $existingRetur = BarangMasukVanSales::where('barang_keluar_id', $request->barang_keluar_id)->exists();
        if ($existingRetur) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['barang_keluar_id' => 'Distribusi ini sudah melakukan retur. Tidak dapat retur dua kali.']);
        }

        // 4. Hitung total retur yang diinput saat ini
        $totalRetur = ($request->galon_kosong ?? 0)
                    + ($request->galon_isi_kembali ?? 0)
                    + ($request->galon_rusak ?? 0)
                    + ($request->galon_merk_lain ?? 0)
                    + ($request->gratis ?? 0)
                    + ($request->terjual ?? 0);

        // 5. Bandingkan dengan jumlah galon yang didistribusikan
        if ($totalRetur > $distribusi->jumlah_galon) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['total' => "Total retur ($totalRetur) melebihi jumlah distribusi ({$distribusi->jumlah_galon}) galon."]);
        }

        // 6. Simpan retur
        BarangMasukVanSales::create([
            'van_sales_id'        => $request->van_sales_id,
            'barang_keluar_id'    => $request->barang_keluar_id,
            'surat_jalan'         => $request->surat_jalan,
            'trip'                => $request->trip,
            'galon_kosong'        => $request->galon_kosong ?? 0,
            'galon_isi_kembali'   => $request->galon_isi_kembali ?? 0,
            'galon_rusak'         => $request->galon_rusak ?? 0,
            'galon_merk_lain'     => $request->galon_merk_lain ?? 0,
            'gratis'              => $request->gratis ?? 0,
            'terjual'             => $request->terjual ?? 0,
            'jam_masuk'           => $request->jam_masuk,
        ]);

        // 7. Update status distribusi menjadi "Selesai"
        BarangKeluarDistribusi::where('id', $request->barang_keluar_id)->update(['status' => 'Selesai']);

        // 8. Kelola stok
        $stok = Stok::first();
        if (!$stok) {
            $stok = Stok::create([
                'galon_isi'         => 0,
                'galon_kosong'      => 0,
                'galon_rusak'       => 0,
                'galon_merek_lain'  => 0,
            ]);
        }

        $stok->increment('galon_isi', $request->galon_isi_kembali ?? 0);
        $stok->increment('galon_kosong', $request->galon_kosong ?? 0);
        $stok->increment('galon_rusak', $request->galon_rusak ?? 0);
        $stok->increment('galon_merek_lain', $request->galon_merk_lain ?? 0);

        // 9. Redirect sukses
        return redirect()
            ->route('barang.masuk.vansales')
            ->with('success', 'Retur van sales berhasil disimpan');
    }
}