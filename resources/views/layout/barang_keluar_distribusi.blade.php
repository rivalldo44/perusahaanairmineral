@extends('layout.app')

@section('content')

<!-- HEADER -->
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">

    <div>

        <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">
            Barang Keluar Van Sales
        </h1>

        <p class="text-slate-500 mt-2 text-base lg:text-lg">
            Distribusi galon isi ke van sales
        </p>

    </div>

</div>

<!-- ALERT SUCCESS -->
@if(session('success'))

    <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl">

        {{ session('success') }}

    </div>

@endif

<!-- ALERT ERROR -->
@if(session('error'))

    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-2xl">

        {{ session('error') }}

    </div>

@endif

<!-- VALIDATION -->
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

    <div class="mb-8">

        <h2 class="text-2xl font-bold text-slate-800">
            Form Distribusi
        </h2>

        <p class="text-slate-500 mt-1">
            Input pengeluaran galon isi
        </p>

    </div>

    <form action="{{ route('barang.keluar.distribusi.store') }}"
          method="POST">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            <!-- VAN SALES -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">
                    Van Sales
                </label>

                <select
                    name="van_sales_id"
                    id="van_sales_id"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="">
                        Pilih Van Sales
                    </option>

                    @foreach($supir as $item)

                        <option
                            value="{{ $item->id }}"
                            data-driver="{{ $item->nama_driver }}"
                            data-kendaraan="{{ $item->no_kendaraan }}">

                            {{ $item->nama_van_sales }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- NAMA SUPIR -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">
                    Nama Supir
                </label>

                <input type="text"
                       id="nama_supir"
                       readonly
                       class="w-full bg-slate-200 border border-slate-200 rounded-2xl px-5 py-4 outline-none">

            </div>

            <!-- NOMOR BP -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">
                    Nomor BP
                </label>

                <input type="text"
                       id="no_bp"
                       readonly
                       class="w-full bg-slate-200 border border-slate-200 rounded-2xl px-5 py-4 outline-none">

            </div>

            <!-- SURAT JALAN -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">
                    Surat Jalan
                </label>

                <input type="text"
                       name="surat_jalan"
                       value="{{ old('surat_jalan') }}"
                       placeholder="Masukkan surat jalan"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

            </div>

            <!-- TRIP -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">
                    Trip
                </label>

                <select
                    name="trip"
                    class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="">
                        Pilih Trip
                    </option>

                    <option value="Trip 1">Trip 1</option>
                    <option value="Trip 2">Trip 2</option>
                    <option value="Trip 3">Trip 3</option>

                </select>

            </div>

            <!-- JUMLAH GALON -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">
                    Jumlah Galon
                </label>

                <input type="number"
                       name="jumlah_galon"
                       value="{{ old('jumlah_galon') }}"
                       placeholder="Jumlah galon"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

            </div>

            <!-- JAM -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">
                    Jam Keberangkatan
                </label>

                <input type="time"
                       name="jam_keberangkatan"
                       value="{{ old('jam_keberangkatan') }}"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

            </div>

        </div>

        <!-- BUTTON -->
        <div class="mt-8 flex justify-end">

            <button type="submit"
                    class="bg-gradient-to-r from-blue-600 to-cyan-400 text-white px-8 py-4 rounded-2xl font-semibold shadow-lg hover:scale-[1.02] transition">

                Simpan Distribusi

            </button>

        </div>

    </form>

</div>

<!-- TABLE -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

    <div class="p-6 border-b border-slate-100">

        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Distribusi
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full min-w-[1000px]">

            <thead class="bg-slate-50 border-y border-slate-200">

                <tr>

                    <th class="px-6 py-5 text-left">No</th>
                    <th class="px-6 py-5 text-left">Tanggal</th>
                    <th class="px-6 py-5 text-left">Surat Jalan</th>
                    <th class="px-6 py-5 text-left">Van Sales</th>
                    <th class="px-6 py-5 text-left">Driver</th>
                    <th class="px-6 py-5 text-left">Trip</th>
                    <th class="px-6 py-5 text-left">Jumlah</th>
                    <th class="px-6 py-5 text-left">Jam</th>
                    <th class="px-6 py-5 text-center">Status</th>

                </tr>

            </thead>

            <tbody>

                @forelse($distribusi as $item)

                    <tr class="border-b hover:bg-slate-50">

                        <td class="px-6 py-5">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-5">
                            {{ $item->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-5 font-medium">
                            {{ $item->surat_jalan }}
                        </td>

                        <td class="px-6 py-5">
                            {{ $item->vanSales->nama_van_sales ?? '-' }}
                        </td>

                        <td class="px-6 py-5">
                            {{ $item->vanSales->nama_driver ?? '-' }}
                        </td>

                        <td class="px-6 py-5">
                            {{ $item->trip }}
                        </td>

                        <td class="px-6 py-5">
                            {{ number_format($item->jumlah_galon) }} Galon
                        </td>

                        <td class="px-6 py-5">
                            {{ $item->jam_keberangkatan }}
                        </td>

                        <td class="px-6 py-5">

                            @if($item->status == 'Berangkat')

                                <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm">
                                    Berangkat
                                </span>

                            @else

                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">
                                    Selesai
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="9"
                            class="text-center py-10 text-slate-400">

                            Belum ada data distribusi

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- CETAK PDF -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 mt-8">

    <h2 class="text-2xl font-bold text-slate-800 mb-5">
        Cetak Laporan Harian Van Sales
    </h2>

    <form action="{{ route('vansales.pdf.harian') }}"
          method="GET"
          class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div>

            <label class="block text-slate-700 font-semibold mb-2">
                Pilih Van Sales
            </label>

            <select
                name="van_sales_id"
                class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none">

                @foreach($supir as $item)

                    <option value="{{ $item->id }}">

                        {{ $item->nama_van_sales }}

                    </option>

                @endforeach

            </select>

        </div>

        <div>

            <label class="block text-slate-700 font-semibold mb-2">
                Pilih Tanggal
            </label>

            <input type="date"
                   name="tanggal"
                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none">

        </div>

        <div class="flex items-end">

            <button type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 text-white py-4 rounded-2xl font-semibold transition">

                Cetak PDF Harian

            </button>

        </div>

    </form>

</div>

<!-- AUTO FILL -->
<script>

    const vanSales = document.getElementById('van_sales_id');

    const namaSupir = document.getElementById('nama_supir');

    const noBp = document.getElementById('no_bp');

    vanSales.addEventListener('change', function () {

        const selected =
            this.options[this.selectedIndex];

        namaSupir.value =
            selected.getAttribute('data-driver') || '';

        noBp.value =
            selected.getAttribute('data-kendaraan') || '';

    });

</script>

@endsection