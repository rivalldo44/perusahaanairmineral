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

    <!-- BUTTON -->
    <div>

        <a href="{{ route('stok') }}"
           class="bg-white border border-slate-200 hover:border-blue-400 text-slate-700 hover:text-blue-600 px-5 py-3 rounded-2xl shadow-sm transition flex items-center gap-2">

            <i data-lucide="warehouse" class="w-5 h-5"></i>

            Lihat Stok Gudang

        </a>

    </div>

</div>

<!-- ALERT SUCCESS -->
@if(session('success'))

    <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl flex items-center gap-3">

        <i data-lucide="badge-check" class="w-6 h-6"></i>

        {{ session('success') }}

    </div>

@endif

<!-- ALERT ERROR -->
@if(session('error'))

    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-2xl flex items-center gap-3">

        <i data-lucide="alert-circle" class="w-6 h-6"></i>

        {{ session('error') }}

    </div>

@endif

<!-- FORM -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:p-8 mb-8">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">
                Form Distribusi Van Sales
            </h2>

            <p class="text-slate-500 mt-1">
                Input data pengeluaran galon isi
            </p>

        </div>

        <div class="hidden lg:flex w-16 h-16 rounded-2xl bg-blue-100 items-center justify-center">

            <i data-lucide="truck"
               class="w-8 h-8 text-blue-600">
            </i>

        </div>

    </div>

    <!-- FORM -->
    <form action="{{ route('barang.keluar.distribusi.store') }}"
          method="POST">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            <!-- SURAT JALAN -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">

                    Nomor Surat Jalan

                </label>

                <div class="relative">

                    <i data-lucide="file-text"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="text"
                           name="surat_jalan"
                           value="{{ old('surat_jalan') }}"
                           placeholder="Masukkan surat jalan"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

                @error('surat_jalan')

                    <p class="text-red-500 text-sm mt-2">

                        {{ $message }}

                    </p>

                @enderror

            </div>

            <!-- NAMA SUPIR -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">

                    Nama Supir

                </label>

                <div class="relative">

                    <i data-lucide="user"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="text"
                           name="nama_supir"
                           value="{{ old('nama_supir') }}"
                           placeholder="Masukkan nama supir"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

            <!-- NOMOR BP -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">

                    Nomor BP

                </label>

                <div class="relative">

                    <i data-lucide="truck"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="text"
                           name="no_bp"
                           value="{{ old('no_bp') }}"
                           placeholder="Contoh BP 1234 XX"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

            <!-- JUMLAH GALON -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">

                    Jumlah Galon Isi

                </label>

                <div class="relative">

                    <i data-lucide="package"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="number"
                           name="jumlah_galon"
                           value="{{ old('jumlah_galon') }}"
                           placeholder="Masukkan jumlah galon"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

            <!-- TRIP -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">

                    Trip

                </label>

                <div class="relative">

                    <i data-lucide="route"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <select name="trip"
                            class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500 appearance-none">

                        <option value="">-- Pilih Trip --</option>

                        <option value="Trip 1">Trip 1</option>
                        <option value="Trip 2">Trip 2</option>
                        <option value="Trip 3">Trip 3</option>

                    </select>

                </div>

            </div>

            <!-- JAM -->
            <div>

                <label class="block text-slate-700 font-semibold mb-2">

                    Jam Keberangkatan

                </label>

                <div class="relative">

                    <i data-lucide="clock-3"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="time"
                           name="jam_keberangkatan"
                           value="{{ old('jam_keberangkatan') }}"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

        </div>

        <!-- BUTTON -->
        <div class="mt-8 flex justify-end">

            <button type="submit"
                    class="bg-gradient-to-r from-blue-600 to-cyan-400 hover:scale-[1.02] transition text-white px-8 py-4 rounded-2xl font-semibold flex items-center gap-3 shadow-lg">

                <i data-lucide="save"></i>

                Simpan Distribusi

            </button>

        </div>

    </form>

</div>

<!-- TABLE -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

    <!-- HEADER -->
    <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">

                Riwayat Distribusi

            </h2>

            <p class="text-slate-500 text-sm mt-1">

                Data pengeluaran galon isi ke van sales

            </p>

        </div>

        <!-- SEARCH -->
        <div class="relative w-full lg:w-80">

            <i data-lucide="search"
               class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
            </i>

            <input type="text"
                   placeholder="Cari supir atau surat jalan..."
                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-4 py-3 outline-none focus:ring-2 focus:ring-blue-400">

        </div>

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[1000px]">

            <thead class="bg-slate-50 border-y border-slate-200">

                <tr>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        No
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Tanggal
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Surat Jalan
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Supir
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Nomor BP
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Trip
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Jumlah
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Jam
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($data as $item)

                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-6 py-5">

                            {{ $loop->iteration }}

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->created_at->format('d M Y') }}

                        </td>

                        <td class="px-6 py-5 font-medium">

                            {{ $item->surat_jalan }}

                        </td>

                        <td class="px-6 py-5 text-slate-800 font-medium">

                            {{ $item->nama_supir }}

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->no_bp }}

                        </td>

                        <td class="px-6 py-5">

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-xl text-sm font-medium">

                                {{ $item->trip }}

                            </span>

                        </td>

                        <td class="px-6 py-5">

                            <span class="font-semibold text-blue-600">

                                {{ number_format($item->jumlah_galon) }}

                            </span>

                            Galon

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->jam_keberangkatan }}

                        </td>

                        <td class="px-6 py-5">

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">

                                Berangkat

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="9"
                            class="text-center py-16 text-slate-400">

                            <div class="flex flex-col items-center justify-center">

                                <i data-lucide="truck"
                                   class="w-16 h-16 mb-4 text-slate-300">
                                </i>

                                <p class="text-lg font-medium">

                                    Belum ada data distribusi

                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection