<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Barang Masuk Van Sales</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON -->
    <script src="https://unpkg.com/lucide@latest"></script>

</head>

<body class="bg-slate-100 font-[Poppins]">

<div class="flex min-h-screen">

    <!-- OVERLAY -->
    <div id="overlay"
         class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden backdrop-blur-sm">
    </div>

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="fixed lg:static top-0 left-0 z-50 w-72 h-screen bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-all duration-300 shadow-2xl overflow-y-auto">

        <div>

            <!-- BRAND -->
            <div class="px-8 py-10 border-b border-blue-700/40">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-2xl bg-white/10 flex items-center justify-center">

                        <i data-lucide="droplets" class="w-8 h-8 text-cyan-300"></i>

                    </div>

                    <div>

                        <h1 class="text-3xl font-bold">
                            SI Distribusi
                        </h1>

                        <p class="text-blue-200 text-lg">
                            Air Mineral
                        </p>

                    </div>

                </div>

            </div>

            <!-- MENU -->
            <div class="px-5 py-8 space-y-3">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition">

                    <i data-lucide="layout-dashboard"></i>

                    Dashboard

                </a>

                <a href="{{ route('vansales') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition">

                    <i data-lucide="truck"></i>

                    Van Sales

                </a>

                <a href="{{ route('stok') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition">

                    <i data-lucide="warehouse"></i>

                    Stok Gudang

                </a>

                <!-- TITLE -->
                <p class="text-blue-300 text-sm px-2 pt-5 pb-2 uppercase tracking-widest">
                    Barang Masuk
                </p>

                <a href="{{ route('barang.masuk.pabrik') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition">

                    <i data-lucide="factory"></i>

                    Dari Pabrik

                </a>

                <!-- ACTIVE -->
                <a href="{{ route('barang.masuk.vansales') }}"
                   class="flex items-center gap-4 bg-gradient-to-r from-blue-500 to-cyan-400 px-5 py-4 rounded-2xl text-lg font-semibold shadow-lg">

                    <i data-lucide="rotate-ccw"></i>

                    Dari Van Sales

                </a>

            </div>

        </div>

        <!-- USER -->
        <div class="p-6 border-t border-blue-700/40">

            <div class="bg-white/10 rounded-2xl p-4 flex items-center gap-4">

                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-xl font-bold">
                    AD
                </div>

                <div>

                    <h2 class="font-semibold text-lg">
                        Administrator
                    </h2>

                    <p class="text-blue-200 text-sm">
                        admin@system.com
                    </p>

                </div>

            </div>

        </div>

    </aside>

    <!-- MAIN -->
    <main class="flex-1 min-w-0">

        <!-- TOPBAR -->
        <header class="bg-white border-b sticky top-0 z-30">

            <div class="flex items-center justify-between px-5 lg:px-10 py-5">

                <div class="flex items-center gap-4">

                    <!-- MOBILE -->
                    <button id="menuBtn"
                            class="lg:hidden w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center">

                        <i data-lucide="menu" class="w-6 h-6"></i>

                    </button>

                    <div>

                        <h1 class="text-2xl lg:text-4xl font-bold text-slate-800">
                            Barang Masuk Van Sales
                        </h1>

                        <p class="text-slate-500 text-sm lg:text-lg mt-1">
                            Input pengembalian galon dari van sales
                        </p>

                    </div>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <section class="p-5 lg:p-10">

            <!-- ALERT -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>
            @endif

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
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 mb-8">

                <div class="mb-6">

                    <h2 class="text-2xl font-bold text-slate-800">
                        Form Retur Van Sales
                    </h2>

                    <p class="text-slate-500 mt-1">
                        Input data pengembalian dari van sales
                    </p>

                </div>

                <form action="{{ route('barang.masuk.vansales.store') }}" method="POST">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                        <!-- PILIH VAN SALES -->
                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Pilih Van Sales
                            </label>

                            <select
                                name="van_sales_id"
                                id="van_sales_id"
                                class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                                <option value="">
                                    Pilih Van Sales
                                </option>

                                @foreach($vansales as $van)

                                    <option
                                        value="{{ $van->id }}"
                                        data-driver="{{ $van->nama_driver }}"
                                        data-kendaraan="{{ $van->no_kendaraan }}"
                                        {{ old('van_sales_id') == $van->id ? 'selected' : '' }}>

                                        {{ $van->nama_van_sales }} - {{ $van->wilayah }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- NAMA SUPIR -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Supir
                            </label>

                            <input type="text"
                                   id="nama_supir"
                                   name="nama_supir"
                                   readonly
                                   class="w-full bg-slate-200 border border-slate-200 rounded-2xl px-5 py-4 outline-none">

                        </div>

                        <!-- NOMOR BP -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nomor BP
                            </label>

                            <input type="text"
                                   id="no_bp"
                                   name="no_bp"
                                   readonly
                                   class="w-full bg-slate-200 border border-slate-200 rounded-2xl px-5 py-4 outline-none">

                        </div>

                        <!-- SURAT JALAN -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nomor Surat Jalan
                            </label>

                            <input type="text"
                                   name="surat_jalan"
                                   value="{{ old('surat_jalan') }}"
                                   placeholder="SJ-2026-001"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- TRIP -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Trip
                            </label>

                            <select
                                name="trip"
                                class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                                <option value="">Pilih Trip</option>

                                <option value="Trip 1">Trip 1</option>
                                <option value="Trip 2">Trip 2</option>
                                <option value="Trip 3">Trip 3</option>

                            </select>

                        </div>

                        <!-- GALON KOSONG -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Galon Kosong
                            </label>

                            <input type="number"
                                   name="galon_kosong"
                                   value="0"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- GALON ISI -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Galon Isi Kembali
                            </label>

                            <input type="number"
                                   name="galon_isi"
                                   value="0"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- GALON RUSAK -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Galon Rusak
                            </label>

                            <input type="number"
                                   name="galon_rusak"
                                   value="0"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- GALON MERK LAIN -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Galon Merk Lain
                            </label>

                            <input type="number"
                                   name="galon_merek_lain"
                                   value="0"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- GRATIS -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Gratis
                            </label>

                            <input type="number"
                                   name="gratis"
                                   value="0"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- TERJUAL -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Terjual
                            </label>

                            <input type="number"
                                   name="terjual"
                                   value="0"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- JAM MASUK -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Jam Masuk
                            </label>

                            <input type="time"
                                   name="jam_masuk"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-8 flex justify-end">

                        <button type="submit"
                                class="bg-gradient-to-r from-blue-600 to-cyan-400 hover:scale-[1.02] transition text-white px-8 py-4 rounded-2xl font-semibold shadow-lg">

                            Simpan Retur

                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

<script>

    lucide.createIcons();

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    menuBtn.addEventListener('click', () => {

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

    });

    overlay.addEventListener('click', () => {

        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');

    });

    // AUTO FILL VAN SALES

    const vanSalesSelect = document.getElementById('van_sales_id');

    const namaSupir = document.getElementById('nama_supir');

    const noBp = document.getElementById('no_bp');

    vanSalesSelect.addEventListener('change', function () {

        const selectedOption = this.options[this.selectedIndex];

        namaSupir.value =
            selectedOption.getAttribute('data-driver') || '';

        noBp.value =
            selectedOption.getAttribute('data-kendaraan') || '';

    });

</script>

</body>
</html>