<?php

namespace App\Exports;

use App\Models\BarangMasukVanSales;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanVanSalesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $tanggal;
    protected $harga;
    
    public function __construct($tanggal, $harga)
    {
        $this->tanggal = $tanggal;
        $this->harga = $harga;
    }
    
    public function collection()
    {
        $rekap = BarangMasukVanSales::with('vanSales')
            ->whereDate('created_at', $this->tanggal)
            ->get()
            ->groupBy('van_sales_id');
        
        $data = [];
        foreach ($rekap as $vanSalesId => $items) {
            $van = $items->first()->vanSales;
            if (!$van) continue;
            
            $kosong    = $items->sum('galon_kosong');
            $isi       = $items->sum('galon_isi_kembali');
            $barter    = $items->sum('galon_merk_lain');
            $merekLain = $items->sum('galon_merk_lain');
            $gratis    = $items->sum('gratis');
            $rusak     = $items->sum('galon_rusak');
            $terjual   = $items->sum('terjual');
            
            $qty = $kosong + $merekLain + $terjual - $gratis - $rusak;
            if ($qty < 0) $qty = 0;
            
            $total = $qty * $this->harga;
            
            $data[] = (object) [
                'nama'    => $van->nama_van_sales,
                'kosong'  => $kosong,
                'isi'     => $isi,
                'barter'  => $barter,
                'merek'   => $merekLain,
                'gratis'  => $gratis,
                'rusak'   => $rusak,
                'terjual' => $terjual,
                'qty'     => $qty,
                'total'   => $total,
            ];
        }
        return collect($data);
    }
    
    public function headings(): array
    {
        return [
            'Van Sales', 'Kosong Kembali', 'Isi Kembali', 'Barter (Merek Lain)',
            'Merek Lain', 'Gratis', 'Rusak', 'Terjual', 'Qty Penjualan', 'Total Penjualan (Rp)'
        ];
    }
    
    public function map($row): array
    {
        return [
            $row->nama,
            $row->kosong,
            $row->isi,
            $row->barter,
            $row->merek,
            $row->gratis,
            $row->rusak,
            $row->terjual,
            $row->qty,
            'Rp ' . number_format($row->total, 0, ',', '.'),
        ];
    }
}