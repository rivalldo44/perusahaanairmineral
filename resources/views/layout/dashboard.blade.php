@extends('layout.app')

@section('content')

<!-- DATE & INFO -->
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">

    <div>

        <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">
            Dashboard Gudang
        </h1>

        <p class="text-slate-500 text-base lg:text-lg mt-2">
            Monitoring distribusi dan stok galon hari ini 👋
        </p>

        <p class="text-slate-400 text-sm mt-1">
            {{ now()->translatedFormat('l, d F Y') }}
        </p>

    </div>

    <!-- INFO -->
    <div class="flex flex-wrap gap-4">

        <div class="bg-white px-5 py-4 rounded-3xl shadow-sm border border-slate-100 min-w-[170px]">

            <p class="text-slate-500 text-sm">
                Van Sales Aktif
            </p>

            <h3 class="text-3xl font-bold text-slate-800 mt-2">

                {{ $totalVanSales }}

            </h3>

        </div>

        <div class="bg-white px-5 py-4 rounded-3xl shadow-sm border border-slate-100 min-w-[170px]">

            <p class="text-slate-500 text-sm">
                Total Stok
            </p>

            <h3 class="text-3xl font-bold text-slate-800 mt-2">

                {{ number_format($galonIsi + $galonKosong) }}

            </h3>

        </div>

    </div>

</div>

<!-- PERINGATAN STOK MINIM (Galon Isi < 1000) -->
@if(isset($isStokMinim) && $isStokMinim)
    <div class="bg-red-100 border-l-4 border-red-600 text-red-700 p-4 mb-6 rounded-lg shadow-sm flex items-start gap-3" role="alert">
        <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600 flex-shrink-0"></i>
        <div>
            <p class="font-semibold">⚠️ Stok Gudang Sudah Minim!</p>
            <p class="text-sm">Stok galon isi saat ini <strong>{{ number_format($stokGalon) }}</strong> < 1000. Segera lakukan pemesanan ke pabrik.</p>
        </div>
    </div>
@endif

<!-- CARD STOK -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

    <!-- GALON ISI -->
    <div class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition duration-300 border border-slate-100">

        <div class="flex items-center justify-between mb-6">

            <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center">

                <i data-lucide="droplets" class="w-8 h-8 text-blue-600"></i>

            </div>

            <span class="text-sm bg-blue-50 text-blue-600 px-3 py-1 rounded-full font-medium">
                Ready
            </span>

        </div>

        <p class="text-slate-500 text-lg">
            Stok Galon Isi
        </p>

        <h2 class="text-4xl font-bold mt-2 text-slate-800">

            {{ number_format($galonIsi) }}

        </h2>

        <p class="text-green-500 text-sm mt-3 font-medium">
            Data realtime gudang
        </p>

    </div>

    <!-- GALON KOSONG -->
    <div class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition duration-300 border border-slate-100">

        <div class="flex items-center justify-between mb-6">

            <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center">

                <i data-lucide="package-check" class="w-8 h-8 text-green-600"></i>

            </div>

            <span class="text-sm bg-green-50 text-green-600 px-3 py-1 rounded-full font-medium">
                Gudang
            </span>

        </div>

        <p class="text-slate-500 text-lg">
            Galon Kosong
        </p>

        <h2 class="text-4xl font-bold mt-2 text-slate-800">

            {{ number_format($galonKosong) }}

        </h2>

        <p class="text-green-500 text-sm mt-3 font-medium">
            Data realtime gudang
        </p>

    </div>

    <!-- GALON RUSAK -->
    <div class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition duration-300 border border-slate-100">

        <div class="flex items-center justify-between mb-6">

            <div class="w-16 h-16 rounded-2xl bg-red-100 flex items-center justify-center">

                <i data-lucide="alert-triangle" class="w-8 h-8 text-red-600"></i>

            </div>

            <span class="text-sm bg-red-50 text-red-600 px-3 py-1 rounded-full font-medium">
                Warning
            </span>

        </div>

        <p class="text-slate-500 text-lg">
            Galon Rusak
        </p>

        <h2 class="text-4xl font-bold mt-2 text-slate-800">

            {{ number_format($galonRusak) }}

        </h2>

        <p class="text-red-500 text-sm mt-3 font-medium">
            Perlu pengecekan gudang
        </p>

    </div>

    <!-- MEREK LAIN -->
    <div class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition duration-300 border border-slate-100">

        <div class="flex items-center justify-between mb-6">

            <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center">

                <i data-lucide="archive" class="w-8 h-8 text-orange-600"></i>

            </div>

            <span class="text-sm bg-orange-50 text-orange-600 px-3 py-1 rounded-full font-medium">
                Retur
            </span>

        </div>

        <p class="text-slate-500 text-lg">
            Galon Merek Lain
        </p>

        <h2 class="text-4xl font-bold mt-2 text-slate-800">

            {{ number_format($galonMerekLain) }}

        </h2>

        <p class="text-orange-500 text-sm mt-3 font-medium">
            Menunggu pengembalian
        </p>

    </div>

</div>

<!-- QUICK ACTION (HITAM BOLD) -->
<div class="mb-10">

    <div class="flex items-center justify-between mb-5">

        <h2 class="text-2xl font-bold text-slate-800">
            Quick Action
        </h2>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <a href="{{ route('barang.masuk.pabrik') }}"
           class="block bg-white rounded-3xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100">

            <div class="flex flex-col gap-4">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                    <i data-lucide="factory" class="w-7 h-7 text-black stroke-[2.5]"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-black">Barang Masuk</h3>
                    <p class="text-slate-500 text-sm mt-1">Input stok dari pabrik</p>
                </div>
            </div>

        </a>

        <a href="{{ route('barang.masuk.vansales') }}"
           class="block bg-white rounded-3xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100">

            <div class="flex flex-col gap-4">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                    <i data-lucide="rotate-ccw" class="w-7 h-7 text-black stroke-[2.5]"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-black">Retur Van Sales</h3>
                    <p class="text-slate-500 text-sm mt-1">Input galon kembali</p>
                </div>
            </div>

        </a>

        <a href="{{ route('barang.keluar.distribusi') }}"
           class="block bg-white rounded-3xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100">

            <div class="flex flex-col gap-4">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                    <i data-lucide="truck" class="w-7 h-7 text-black stroke-[2.5]"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-black">Distribusi</h3>
                    <p class="text-slate-500 text-sm mt-1">Pengeluaran galon isi</p>
                </div>
            </div>

        </a>

        <a href="{{ route('barang.keluar.pabrik') }}"
           class="block bg-white rounded-3xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100">

            <div class="flex flex-col gap-4">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                    <i data-lucide="undo-2" class="w-7 h-7 text-black stroke-[2.5]"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-black">Kirim Pabrik</h3>
                    <p class="text-slate-500 text-sm mt-1">Kirim galon kosong</p>
                </div>
            </div>

        </a>

    </div>

</div>

<!-- STATUS -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- AKTIVITAS -->
    <div class="xl:col-span-2 bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

        <div class="flex items-center justify-between mb-6">

            <h2 class="text-2xl font-bold text-slate-800">
                Status Gudang
            </h2>

        </div>

        <div class="space-y-5">

            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">

                <div class="flex items-start gap-3">

                    <i data-lucide="warehouse" class="w-6 h-6 text-blue-500"></i>

                    <div>

                        <h3 class="font-semibold text-blue-700">
                            Stok Galon Isi
                        </h3>

                        <p class="text-blue-500 text-sm mt-1">

                            Total stok tersedia:
                            {{ number_format($galonIsi) }} galon

                        </p>

                    </div>

                </div>

            </div>

            <div class="bg-green-50 border border-green-100 rounded-2xl p-4">

                <div class="flex items-start gap-3">

                    <i data-lucide="package-check" class="w-6 h-6 text-green-500"></i>

                    <div>

                        <h3 class="font-semibold text-green-700">
                            Galon Kosong
                        </h3>

                        <p class="text-green-500 text-sm mt-1">

                            Total galon kosong:
                            {{ number_format($galonKosong) }} galon

                        </p>

                    </div>

                </div>

            </div>

            <div class="bg-red-50 border border-red-100 rounded-2xl p-4">

                <div class="flex items-start gap-3">

                    <i data-lucide="alert-circle" class="w-6 h-6 text-red-500"></i>

                    <div>

                        <h3 class="font-semibold text-red-700">
                            Galon Rusak
                        </h3>

                        <p class="text-red-500 text-sm mt-1">

                            Total galon rusak:
                            {{ number_format($galonRusak) }} galon

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- INFO -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

        <div class="flex items-center justify-between mb-6">

            <h2 class="text-2xl font-bold text-slate-800">
                Informasi Sistem
            </h2>

        </div>

        <div class="space-y-4">

            <div class="bg-slate-50 rounded-2xl p-4">

                <p class="text-slate-500 text-sm">
                    Total Van Sales
                </p>

                <h3 class="text-3xl font-bold text-slate-800 mt-2">

                    {{ $totalVanSales }}

                </h3>

            </div>

            <div class="bg-slate-50 rounded-2xl p-4">

                <p class="text-slate-500 text-sm">
                    Total Semua Stok
                </p>

                <h3 class="text-3xl font-bold text-slate-800 mt-2">

                    {{
                        number_format(
                            $galonIsi +
                            $galonKosong +
                            $galonRusak +
                            $galonMerekLain
                        )
                    }}

                </h3>

            </div>

        </div>

    </div>

</div>

@endsection