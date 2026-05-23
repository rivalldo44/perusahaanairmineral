@extends('layout.app')

@section('content')

<!-- HEADER PAGE -->
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">

    <div>

        <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">
            Stok Produk
        </h1>

        <p class="text-slate-500 mt-2">
            Monitoring stok galon dan riwayat barang masuk
        </p>

    </div>

    <!-- BUTTON -->
    <div class="flex flex-wrap gap-3">

        <a href="{{ route('barang.masuk.pabrik') }}"
           class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white px-5 py-3 rounded-2xl shadow-lg hover:scale-[1.02] transition flex items-center gap-2">

            <i data-lucide="plus-circle" class="w-5 h-5"></i>

            Tambah Barang Masuk

        </a>

    </div>

</div>

<!-- CARD STOK -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

    <!-- GALON ISI -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl transition duration-300">

        <div class="flex items-center justify-between mb-5">

            <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center">

                <i data-lucide="droplets" class="w-7 h-7 text-green-600"></i>

            </div>

            <span class="bg-green-50 text-green-600 px-3 py-1 rounded-full text-sm font-medium">
                Tersedia
            </span>

        </div>

        <p class="text-slate-500 text-lg">
            Galon Isi
        </p>

        <h2 class="text-4xl font-bold text-slate-800 mt-2">

            {{ number_format($galonIsi) }}

        </h2>

    </div>

    <!-- GALON KOSONG -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl transition duration-300">

        <div class="flex items-center justify-between mb-5">

            <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center">

                <i data-lucide="package-check" class="w-7 h-7 text-blue-600"></i>

            </div>

            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-sm font-medium">
                Gudang
            </span>

        </div>

        <p class="text-slate-500 text-lg">
            Galon Kosong
        </p>

        <h2 class="text-4xl font-bold text-slate-800 mt-2">

            {{ number_format($galonKosong) }}

        </h2>

    </div>

    <!-- GALON RUSAK -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl transition duration-300">

        <div class="flex items-center justify-between mb-5">

            <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center">

                <i data-lucide="alert-triangle" class="w-7 h-7 text-red-600"></i>

            </div>

            <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-sm font-medium">
                Rusak
            </span>

        </div>

        <p class="text-slate-500 text-lg">
            Galon Rusak
        </p>

        <h2 class="text-4xl font-bold text-slate-800 mt-2">

            {{ number_format($galonRusak) }}

        </h2>

    </div>

    <!-- GALON MEREK LAIN -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl transition duration-300">

        <div class="flex items-center justify-between mb-5">

            <div class="w-14 h-14 rounded-2xl bg-orange-100 flex items-center justify-center">

                <i data-lucide="archive" class="w-7 h-7 text-orange-600"></i>

            </div>

            <span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                Supplier
            </span>

        </div>

        <p class="text-slate-500 text-lg">
            Galon Merek Lain
        </p>

        <h2 class="text-4xl font-bold text-slate-800 mt-2">

            {{ number_format($galonMerekLain) }}

        </h2>

    </div>

</div>

<!-- TABLE -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

    <!-- HEADER TABLE -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-slate-100">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">
                Riwayat Barang Masuk
            </h2>

            <p class="text-slate-500 text-sm mt-1">
                Data stok barang masuk dari supplier dan pabrik
            </p>

        </div>

        <!-- SEARCH -->
        <div class="relative w-full lg:w-80">

            <i data-lucide="search"
               class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
            </i>

            <input type="text"
                   placeholder="Cari supplier..."
                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-4 py-3 outline-none focus:ring-2 focus:ring-blue-400">

        </div>

    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[900px]">

            <thead class="bg-slate-50">

                <tr class="text-left text-slate-500 text-sm uppercase">

                    <th class="px-6 py-4 font-semibold">
                        No
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Tanggal
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Supplier
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        No Polisi
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Jumlah
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Staff
                    </th>

                    <th class="px-6 py-4 font-semibold">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100 text-slate-700">

                @forelse($barangMasuk as $item)

                    <tr class="hover:bg-slate-50 transition duration-200">

                        <td class="px-6 py-5">

                            {{ $loop->iteration }}

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->created_at->format('d M Y') }}

                        </td>

                        <td class="px-6 py-5 font-medium">

                            {{ $item->supplier }}

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->no_bp }}

                        </td>

                        <td class="px-6 py-5">

                            <span class="font-semibold text-blue-600">

                                {{ number_format($item->jumlah_galon) }}

                            </span>

                            Galon

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->staff_pemeriksa }}

                        </td>

                        <td class="px-6 py-5">

                            <span class="bg-green-100 text-green-600 px-4 py-2 rounded-xl text-sm font-medium">

                                {{ $item->status }}

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="text-center py-16 text-slate-400">

                            <div class="flex flex-col items-center justify-center">

                                <i data-lucide="inbox"
                                   class="w-16 h-16 mb-4 text-slate-300">
                                </i>

                                <p class="text-lg font-medium">
                                    Belum ada data barang masuk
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