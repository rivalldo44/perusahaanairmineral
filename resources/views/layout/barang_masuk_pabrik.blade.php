@extends('layout.app')

@section('content')

<!-- HEADER -->
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">

    <div>

        <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">
            Barang Masuk Pabrik
        </h1>

        <p class="text-slate-500 mt-2 text-base lg:text-lg">
            Input penerimaan galon dari supplier / pabrik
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

<!-- SUCCESS -->
@if(session('success'))

    <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl flex items-center gap-3">

        <i data-lucide="badge-check" class="w-6 h-6"></i>

        {{ session('success') }}

    </div>

@endif

<!-- ERROR -->
@if($errors->any())

    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-2xl">

        <div class="flex items-center gap-2 mb-3">

            <i data-lucide="alert-circle" class="w-5 h-5"></i>

            <span class="font-semibold">
                Terjadi kesalahan:
            </span>

        </div>

        <ul class="list-disc pl-5 space-y-1">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<!-- FORM -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:p-8 mb-8">

    <div class="mb-8">

        <h2 class="text-2xl font-bold text-slate-800">
            Form Barang Masuk
        </h2>

        <p class="text-slate-500 mt-1">
            Lengkapi data penerimaan barang dari pabrik
        </p>

    </div>

    <form action="{{ route('barang.masuk.pabrik.store') }}"
          method="POST">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            <!-- NO BP -->
            <div>

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Nomor Polisi Kendaraan

                </label>

                <div class="relative">

                    <i data-lucide="truck"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="text"
                           name="no_bp"
                           value="{{ old('no_bp') }}"
                           placeholder="Contoh: BP 1234 XX"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

            <!-- JUMLAH -->
            <div>

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Jumlah Galon

                </label>

                <div class="relative">

                    <i data-lucide="package"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="number"
                           name="jumlah_galon"
                           value="{{ old('jumlah_galon') }}"
                           placeholder="Masukkan jumlah galon"
                           min="1"
                           required
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

            <!-- JAM -->
            <div>

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Jam Masuk

                </label>

                <div class="relative">

                    <i data-lucide="clock-3"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="time"
                           name="jam_masuk"
                           value="{{ old('jam_masuk') }}"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

            <!-- STAFF -->
            <div>

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Staff Pemeriksa

                </label>

                <div class="relative">

                    <i data-lucide="user"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="text"
                           name="staff_pemeriksa"
                           value="{{ old('staff_pemeriksa') }}"
                           placeholder="Nama staff"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

            <!-- SUPPLIER -->
            <div>

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Supplier / Pabrik

                </label>

                <div class="relative">

                    <i data-lucide="factory"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="text"
                           name="supplier"
                           value="{{ old('supplier') }}"
                           placeholder="Nama supplier"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

            <!-- SURAT JALAN -->
            <div>

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Nomor Surat Jalan

                </label>

                <div class="relative">

                    <i data-lucide="file-text"
                       class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2">
                    </i>

                    <input type="text"
                           name="surat_jalan"
                           value="{{ old('surat_jalan') }}"
                           placeholder="SJ-2026-001"
                           class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                </div>

            </div>

        </div>

        <!-- BUTTON -->
        <div class="mt-8 flex justify-end">

            <button type="submit"
                    class="bg-gradient-to-r from-blue-600 to-cyan-400 hover:scale-[1.02] transition text-white px-8 py-4 rounded-2xl font-semibold shadow-lg flex items-center gap-2">

                <i data-lucide="save" class="w-5 h-5"></i>

                Simpan Barang Masuk

            </button>

        </div>

    </form>

</div>

<!-- TABLE -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

    <!-- HEADER TABLE -->
    <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">
                Histori Barang Masuk
            </h2>

            <p class="text-slate-500 text-sm mt-1">
                Riwayat barang masuk dari supplier / pabrik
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

        <table class="w-full min-w-[1100px]">

            <thead class="bg-slate-50 border-y border-slate-200">

                <tr>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        No
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Tanggal
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        No BP
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Supplier
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Surat Jalan
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Jumlah
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Jam
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Staff
                    </th>

                    <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($barangMasuk as $item)

                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-6 py-5">

                            {{ $loop->iteration }}

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->created_at->format('d M Y') }}

                        </td>

                        <td class="px-6 py-5 font-medium">

                            {{ $item->no_bp }}

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->supplier }}

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->surat_jalan }}

                        </td>

                        <td class="px-6 py-5">

                            <span class="font-semibold text-blue-600">

                                {{ number_format($item->jumlah_galon) }}

                            </span>

                            Galon

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->jam_masuk }}

                        </td>

                        <td class="px-6 py-5">

                            {{ $item->staff_pemeriksa }}

                        </td>

                        <td class="px-6 py-5">

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">

                                Diterima

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="9"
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