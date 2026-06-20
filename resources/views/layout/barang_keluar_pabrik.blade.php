@extends('layout.app')

@section('content')

<!-- HEADER (hitam bold) -->
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">

    <div>

        <h1 class="text-3xl lg:text-4xl font-extrabold text-black">
            Kirim Galon ke Pabrik
        </h1>

        <p class="text-black font-medium mt-2 text-base lg:text-lg">
            Pengiriman galon kosong, rusak, dan merek lain kembali ke pabrik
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

<!-- CARD STOK (3 kolom: galon kosong, rusak, merek lain) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

    <!-- Stok Galon Kosong -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-md p-6">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-black font-bold text-lg">
                    Stok Galon Kosong
                </p>

                <h2 class="text-4xl font-extrabold text-black mt-2">

                    {{ number_format($stok->galon_kosong) }}

                    <span class="text-2xl font-bold text-black">
                        Galon
                    </span>

                </h2>

            </div>

            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">

                <i data-lucide="package" class="w-8 h-8 text-black stroke-[2.5]"></i>

            </div>

        </div>

    </div>

    <!-- Stok Galon Rusak -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-md p-6">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-black font-bold text-lg">
                    Stok Galon Rusak
                </p>

                <h2 class="text-4xl font-extrabold text-black mt-2">

                    {{ number_format($stok->galon_rusak) }}

                    <span class="text-2xl font-bold text-black">
                        Galon
                    </span>

                </h2>

            </div>

            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">

                <i data-lucide="alert-triangle" class="w-8 h-8 text-black stroke-[2.5]"></i>

            </div>

        </div>

    </div>

    <!-- Stok Galon Merek Lain -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-md p-6">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-black font-bold text-lg">
                    Stok Galon Merek Lain
                </p>

                <h2 class="text-4xl font-extrabold text-black mt-2">

                    {{ number_format($stok->galon_merek_lain) }}

                    <span class="text-2xl font-bold text-black">
                        Galon
                    </span>

                </h2>

            </div>

            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">

                <i data-lucide="archive" class="w-8 h-8 text-black stroke-[2.5]"></i>

            </div>

        </div>

    </div>

</div>

<!-- FORM -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:p-8 mb-8">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">
                Form Pengiriman ke Pabrik
            </h2>

            <p class="text-slate-500 mt-1">
                Input data pengiriman galon kosong, rusak, dan merek lain
            </p>

        </div>

        <div class="hidden lg:flex w-16 h-16 rounded-2xl bg-slate-100 items-center justify-center">

            <i data-lucide="factory" class="w-8 h-8 text-black stroke-[2.5]"></i>

        </div>

    </div>

    <form action="{{ route('barang.keluar.pabrik.store') }}"
          method="POST">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            <!-- SURAT JALAN -->
            <div>

                <label class="block text-black font-bold mb-3">
                    Nomor Surat Jalan
                </label>

                <input type="text"
                       name="surat_jalan"
                       value="{{ old('surat_jalan') }}"
                       placeholder="Masukkan surat jalan"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-black text-black font-medium">

            </div>

            <!-- NOMOR BP -->
            <div>

                <label class="block text-black font-bold mb-3">
                    Nomor BP Kendaraan
                </label>

                <input type="text"
                       name="no_bp"
                       value="{{ old('no_bp') }}"
                       placeholder="Contoh BP 1234 XX"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-black text-black font-medium">

            </div>

            <!-- SUPIR -->
            <div>

                <label class="block text-black font-bold mb-3">
                    Nama Supir
                </label>

                <input type="text"
                       name="nama_supir"
                       value="{{ old('nama_supir') }}"
                       placeholder="Masukkan nama supir"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-black text-black font-medium">

            </div>

            <!-- JUMLAH GALON KOSONG -->
            <div>

                <label class="block text-black font-bold mb-3">
                    Jumlah Galon Kosong
                </label>

                <input type="number"
                       name="jumlah_galon"
                       value="{{ old('jumlah_galon') }}"
                       placeholder="Masukkan jumlah galon kosong"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-black text-black font-medium">

            </div>

            <!-- GALON RUSAK -->
            <div>

                <label class="block text-black font-bold mb-3">
                    Jumlah Galon Rusak
                </label>

                <input type="number"
                       name="galon_rusak"
                       value="{{ old('galon_rusak', 0) }}"
                       placeholder="Masukkan jumlah galon rusak"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-black text-black font-medium">

            </div>

            <!-- GALON MEREK LAIN -->
            <div>

                <label class="block text-black font-bold mb-3">
                    Jumlah Galon Merek Lain
                </label>

                <input type="number"
                       name="galon_merek_lain"
                       value="{{ old('galon_merek_lain', 0) }}"
                       placeholder="Masukkan jumlah galon merek lain"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-black text-black font-medium">

            </div>

            <!-- JAM -->
            <div>

                <label class="block text-black font-bold mb-3">
                    Jam Pengiriman
                </label>

                <input type="time"
                       name="jam_pengiriman"
                       value="{{ old('jam_pengiriman') }}"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-black text-black font-medium">

            </div>

            <!-- STAFF -->
            <div>

                <label class="block text-black font-bold mb-3">
                    Staff pemeriksa
                </label>

                <input type="text"
                       name="staff_gudang"
                       value="{{ old('staff_gudang') }}"
                       placeholder="Nama staff"
                       class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-black text-black font-medium">

            </div>

        </div>

        <!-- TOMBOL KONFIRMASI -->
        <div class="mt-8 flex justify-end">

            <button type="submit"
                    class="bg-white border-2 border-black text-black font-bold px-8 py-4 rounded-2xl flex items-center gap-3 hover:bg-black hover:text-white transition duration-300 shadow-md">

                <i data-lucide="check-circle" class="w-5 h-5"></i>

                Konfirmasi Pengiriman

            </button>

        </div>

    </form>

</div>

<!-- TABLE RIWAYAT -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

    <div class="p-6 border-b border-slate-100">

        <h2 class="text-2xl font-bold text-black">
            Riwayat Pengiriman ke Pabrik
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full min-w-[1000px]">

            <thead class="bg-slate-50 border-y border-slate-200">

                <tr>

                    <th class="text-left px-6 py-5 text-black font-bold">No</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Tanggal</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Surat Jalan</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Nomor BP</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Supir</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Gal. Kosong</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Gal. Rusak</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Gal. Merek Lain</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Jam</th>
                    <th class="text-left px-6 py-5 text-black font-bold">Staff pemeriksa</th>

                </tr>

            </thead>

            <tbody>

                @forelse($data as $item)

                    <tr class="border-b hover:bg-slate-50 transition">

                        <td class="px-6 py-5 text-black">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-5 text-black">
                            {{ $item->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-5 text-black">
                            {{ $item->surat_jalan }}
                        </td>

                        <td class="px-6 py-5 text-black">
                            {{ $item->no_bp }}
                        </td>

                        <td class="px-6 py-5 font-bold text-black">
                            {{ $item->nama_supir }}
                        </td>

                        <td class="px-6 py-5 font-bold text-black">
                            {{ number_format($item->jumlah_galon) }}
                        </td>

                        <td class="px-6 py-5 font-bold text-black">
                            {{ number_format($item->galon_rusak ?? 0) }}
                        </td>

                        <td class="px-6 py-5 font-bold text-black">
                            {{ number_format($item->galon_merek_lain ?? 0) }}
                        </td>

                        <td class="px-6 py-5 text-black">
                            {{ $item->jam_pengiriman }}
                        </td>

                        <td class="px-6 py-5 text-black">
                            {{ $item->staff_gudang }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="10"
                            class="text-center py-10 text-slate-400">

                            Belum ada data pengiriman

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>

    lucide.createIcons();

</script>

@endsection