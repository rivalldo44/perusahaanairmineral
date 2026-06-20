@extends('layout.app')

@section('content')

<!-- HEADER -->
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">
            Barang Masuk Van Sales
        </h1>
        <p class="text-slate-500 mt-2 text-base lg:text-lg">
            Input pengembalian galon dari van sales
        </p>
    </div>
</div>

<!-- SUCCESS -->
@if(session('success'))
    <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl">
        {{ session('success') }}
    </div>
@endif

<!-- ERROR -->
@if ($errors->any())
    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-2xl">
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- FORM -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:p-8 mb-8">

    <form action="{{ route('barang.masuk.vansales.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <!-- VAN SALES -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Van Sales</label>
                <select name="van_sales_id" id="van_sales_id"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Van Sales</option>
                    @foreach($vansales as $van)
                        <option value="{{ $van->id }}"
                            data-driver="{{ $van->nama_driver }}"
                            data-kendaraan="{{ $van->no_kendaraan }}"
                            {{ old('van_sales_id') == $van->id ? 'selected' : '' }}>
                            {{ $van->nama_van_sales }} - {{ $van->wilayah }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- DISTRIBUSI (dengan tampilan jumlah galon & data atribut) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Distribusi</label>
                <select name="barang_keluar_id" id="distribusi_select"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Distribusi</option>
                    @foreach($distribusi as $item)
                        <option value="{{ $item->id }}"
                                data-surat-jalan="{{ $item->surat_jalan }}"
                                data-trip="{{ $item->trip }}"
                                data-jumlah="{{ $item->jumlah_galon }}"
                                {{ old('barang_keluar_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->surat_jalan }} - {{ $item->vanSales->nama_van_sales ?? '-' }} - {{ $item->trip }} ({{ $item->jumlah_galon }} galon)
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- NAMA SUPIR -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Supir</label>
                <input type="text" id="nama_supir" readonly
                    class="w-full bg-slate-200 border border-slate-200 rounded-2xl px-5 py-4 outline-none">
            </div>

            <!-- NOMOR BP -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor BP</label>
                <input type="text" id="no_bp" readonly
                    class="w-full bg-slate-200 border border-slate-200 rounded-2xl px-5 py-4 outline-none">
            </div>

            <!-- SURAT JALAN (auto fill) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Surat Jalan</label>
                <input type="text" name="surat_jalan" id="surat_jalan" value="{{ old('surat_jalan') }}"
                    placeholder="Akan terisi otomatis"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500"
                    readonly>
            </div>

            <!-- TRIP (auto fill) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Trip</label>
                <input type="text" name="trip" id="trip" value="{{ old('trip') }}"
                    placeholder="Akan terisi otomatis"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500"
                    readonly>
            </div>

            <!-- (Optional) Tampilkan jumlah galon dari distribusi yang dipilih -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Galon (Distribusi)</label>
                <input type="text" id="jumlah_galon_display" readonly
                    class="w-full bg-slate-200 border border-slate-200 rounded-2xl px-5 py-4 outline-none"
                    placeholder="Pilih distribusi">
            </div>

            <!-- GALON KOSONG -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Galon Kosong</label>
                <input type="number" name="galon_kosong" value="{{ old('galon_kosong', 0) }}"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- GALON ISI KEMBALI -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Galon isi retur distribusi</label>
                <input type="number" name="galon_isi_kembali" value="{{ old('galon_isi_kembali', 0) }}"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- GALON RUSAK -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Galon Rusak</label>
                <input type="number" name="galon_rusak" value="{{ old('galon_rusak', 0) }}"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- GALON MERK LAIN -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Galon Merk Lain</label>
                <input type="number" name="galon_merk_lain" value="{{ old('galon_merk_lain', 0) }}"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- GRATIS -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Gratis</label>
                <input type="number" name="gratis" value="{{ old('gratis', 0) }}"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- TERJUAL -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Terjual (pelanggan baru)</label>
                <input type="number" name="terjual" value="{{ old('terjual', 0) }}"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- JAM MASUK -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Jam Masuk</label>
                <input type="time" name="jam_masuk" value="{{ old('jam_masuk') }}"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <!-- BUTTON -->
        <div class="mt-8 flex justify-end">
            <button type="submit"
                class="bg-gradient-to-r from-blue-600 to-cyan-400 text-white px-8 py-4 rounded-2xl font-semibold shadow-lg hover:scale-[1.02] transition">
                Simpan Retur
            </button>
        </div>
    </form>
</div>

<!-- TABLE RIWAYAT -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100">
        <h2 class="text-2xl font-bold text-slate-800">Riwayat Retur Van Sales</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1300px]">
            <thead class="bg-slate-50 border-y border-slate-200">
                <tr>
                    <th class="px-6 py-5 text-left">No</th>
                    <th class="px-6 py-5 text-left">Tanggal</th>
                    <th class="px-6 py-5 text-left">Van Sales</th>
                    <th class="px-6 py-5 text-left">Surat Jalan</th>
                    <th class="px-6 py-5 text-left">Trip</th>
                    <th class="px-6 py-5 text-left">Kosong</th>
                    <th class="px-6 py-5 text-left">Galon isi kembali retur distribusi</th>
                    <th class="px-6 py-5 text-left">Rusak</th>
                    <th class="px-6 py-5 text-left">Merk Lain</th>
                    <th class="px-6 py-5 text-left">Gratis</th>
                    <th class="px-6 py-5 text-left">Terjual</th>
                    <th class="px-6 py-5 text-left">Jam</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                    <tr class="border-b hover:bg-slate-50">
                        <td class="px-6 py-5">{{ $loop->iteration }}</td>
                        <td class="px-6 py-5">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-5">{{ $item->vanSales->nama_van_sales ?? '-' }}</td>
                        <td class="px-6 py-5">{{ $item->surat_jalan }}</td>
                        <td class="px-6 py-5">{{ $item->trip }}</td>
                        <td class="px-6 py-5">{{ $item->galon_kosong }}</td>
                        <td class="px-6 py-5">{{ $item->galon_isi_kembali }}</td>
                        <td class="px-6 py-5">{{ $item->galon_rusak }}</td>
                        <td class="px-6 py-5">{{ $item->galon_merk_lain }}</td>
                        <td class="px-6 py-5">{{ $item->gratis }}</td>
                        <td class="px-6 py-5">{{ $item->terjual }}</td>
                        <td class="px-6 py-5">{{ $item->jam_masuk }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="text-center py-10 text-slate-400">
                            Belum ada data retur
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- AUTO FILL SCRIPT untuk Van Sales & Distribusi -->
<script>
    // Auto fill nama supir dan no BP dari pilihan van sales
    const vanSalesSelect = document.getElementById('van_sales_id');
    const namaSupir = document.getElementById('nama_supir');
    const noBp = document.getElementById('no_bp');

    if (vanSalesSelect) {
        vanSalesSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            namaSupir.value = selected.getAttribute('data-driver') || '';
            noBp.value = selected.getAttribute('data-kendaraan') || '';
        });
    }

    // Auto fill surat jalan, trip, dan tampilkan jumlah galon dari pilihan distribusi
    const distribusiSelect = document.getElementById('distribusi_select');
    const inputSuratJalan = document.getElementById('surat_jalan');
    const inputTrip = document.getElementById('trip');
    const displayJumlah = document.getElementById('jumlah_galon_display');

    if (distribusiSelect) {
        distribusiSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const suratJalan = selected.getAttribute('data-surat-jalan') || '';
            const trip = selected.getAttribute('data-trip') || '';
            const jumlahGalon = selected.getAttribute('data-jumlah') || '';

            if (inputSuratJalan) inputSuratJalan.value = suratJalan;
            if (inputTrip) inputTrip.value = trip;
            if (displayJumlah) displayJumlah.value = jumlahGalon ? jumlahGalon + ' galon' : '';
        });
    }
</script>

@endsection