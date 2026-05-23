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
            Jumat, 8 Mei 2026
        </p>
    </div>

    <!-- INFO -->
    <div class="flex flex-wrap gap-4">

        <div class="bg-white px-5 py-4 rounded-3xl shadow-sm border border-slate-100 min-w-[170px]">

            <p class="text-slate-500 text-sm">
                Van Sales Aktif
            </p>

            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                12
            </h3>

        </div>

        <div class="bg-white px-5 py-4 rounded-3xl shadow-sm border border-slate-100 min-w-[170px]">

            <p class="text-slate-500 text-sm">
                Trip Hari Ini
            </p>

            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                28
            </h3>

        </div>

    </div>

</div>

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
            12,450
        </h2>

        <p class="text-green-500 text-sm mt-3 font-medium">
            +12% dari kemarin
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
            4,320
        </h2>

        <p class="text-green-500 text-sm mt-3 font-medium">
            +5% dari kemarin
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
            58
        </h2>

        <p class="text-red-500 text-sm mt-3 font-medium">
            +3 galon hari ini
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
            142
        </h2>

        <p class="text-orange-500 text-sm mt-3 font-medium">
            Perlu pengecekan
        </p>

    </div>

</div>

<!-- QUICK ACTION -->
<div class="mb-10">

    <div class="flex items-center justify-between mb-5">

        <h2 class="text-2xl font-bold text-slate-800">
            Quick Action
        </h2>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <a href="{{ route('barang.masuk.pabrik') }}"
           class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white p-6 rounded-3xl text-left shadow-lg hover:scale-[1.02] transition">

            <i data-lucide="factory" class="w-10 h-10 mb-5"></i>

            <h3 class="text-xl font-semibold">
                Barang Masuk
            </h3>

            <p class="text-white/80 mt-1">
                Input stok dari pabrik
            </p>

        </a>

        <a href="{{ route('barang.masuk.vansales') }}"
           class="bg-gradient-to-r from-emerald-500 to-green-600 text-white p-6 rounded-3xl text-left shadow-lg hover:scale-[1.02] transition">

            <i data-lucide="rotate-ccw" class="w-10 h-10 mb-5"></i>

            <h3 class="text-xl font-semibold">
                Retur Van Sales
            </h3>

            <p class="text-white/80 mt-1">
                Input galon kembali
            </p>

        </a>

        <a href="{{ route('barang.keluar.distribusi') }}"
           class="bg-gradient-to-r from-orange-500 to-amber-500 text-white p-6 rounded-3xl text-left shadow-lg hover:scale-[1.02] transition">

            <i data-lucide="truck" class="w-10 h-10 mb-5"></i>

            <h3 class="text-xl font-semibold">
                Distribusi
            </h3>

            <p class="text-white/80 mt-1">
                Pengeluaran galon isi
            </p>

        </a>

        <a href="#"
           class="bg-gradient-to-r from-red-500 to-rose-500 text-white p-6 rounded-3xl text-left shadow-lg hover:scale-[1.02] transition">

            <i data-lucide="undo-2" class="w-10 h-10 mb-5"></i>

            <h3 class="text-xl font-semibold">
                Kirim Pabrik
            </h3>

            <p class="text-white/80 mt-1">
                Kirim galon kosong
            </p>

        </a>

    </div>

</div>

<!-- TABLE -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- AKTIVITAS -->
    <div class="xl:col-span-2 bg-white rounded-3xl p-6 shadow-sm border border-slate-100 overflow-x-auto">

        <div class="flex items-center justify-between mb-6">

            <h2 class="text-2xl font-bold text-slate-800">
                Aktivitas Hari Ini
            </h2>

        </div>

        <table class="w-full min-w-[700px]">

            <thead>

                <tr class="border-b border-slate-100 text-slate-500 text-left">

                    <th class="pb-4 font-medium">
                        Jam
                    </th>

                    <th class="pb-4 font-medium">
                        Aktivitas
                    </th>

                    <th class="pb-4 font-medium">
                        Supir
                    </th>

                    <th class="pb-4 font-medium">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody class="text-slate-700">

                <tr class="border-b border-slate-100 hover:bg-slate-50 transition">

                    <td class="py-5">
                        08:00
                    </td>

                    <td>
                        Distribusi galon isi
                    </td>

                    <td>
                        Andi Saputra
                    </td>

                    <td>

                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-medium">

                            Berangkat

                        </span>

                    </td>

                </tr>

                <tr class="border-b border-slate-100 hover:bg-slate-50 transition">

                    <td class="py-5">
                        10:20
                    </td>

                    <td>
                        Barang masuk dari pabrik
                    </td>

                    <td>
                        -
                    </td>

                    <td>

                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-medium">

                            Diterima

                        </span>

                    </td>

                </tr>

                <tr class="hover:bg-slate-50 transition">

                    <td class="py-5">
                        14:00
                    </td>

                    <td>
                        Retur galon kosong
                    </td>

                    <td>
                        Budi
                    </td>

                    <td>

                        <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">

                            Kembali

                        </span>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

    <!-- STATUS -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">

        <div class="flex items-center justify-between mb-6">

            <h2 class="text-2xl font-bold text-slate-800">
                Status Gudang
            </h2>

        </div>

        <div class="space-y-5">

            <div class="bg-red-50 border border-red-100 rounded-2xl p-4">

                <div class="flex items-start gap-3">

                    <i data-lucide="alert-circle" class="w-6 h-6 text-red-500"></i>

                    <div>

                        <h3 class="font-semibold text-red-700">
                            Galon Rusak Bertambah
                        </h3>

                        <p class="text-red-500 text-sm mt-1">
                            Ada penambahan 3 galon rusak hari ini.
                        </p>

                    </div>

                </div>

            </div>

            <div class="bg-orange-50 border border-orange-100 rounded-2xl p-4">

                <div class="flex items-start gap-3">

                    <i data-lucide="package-x" class="w-6 h-6 text-orange-500"></i>

                    <div>

                        <h3 class="font-semibold text-orange-700">
                            Merek Lain Menumpuk
                        </h3>

                        <p class="text-orange-500 text-sm mt-1">
                            Segera lakukan pengembalian ke supplier.
                        </p>

                    </div>

                </div>

            </div>

            <div class="bg-green-50 border border-green-100 rounded-2xl p-4">

                <div class="flex items-start gap-3">

                    <i data-lucide="badge-check" class="w-6 h-6 text-green-500"></i>

                    <div>

                        <h3 class="font-semibold text-green-700">
                            Distribusi Stabil
                        </h3>

                        <p class="text-green-500 text-sm mt-1">
                            Semua trip berjalan normal hari ini.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection