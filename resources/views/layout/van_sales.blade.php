<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Van Sales - SI Distribusi</title>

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

                    <div class="w-14 h-14 rounded-2xl bg-white/10 flex items-center justify-center backdrop-blur">

                        <i data-lucide="droplets" class="w-8 h-8 text-cyan-300"></i>

                    </div>

                    <div>

                        <h1 class="text-3xl font-bold tracking-wide">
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

                <!-- DASHBOARD -->
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                    <i data-lucide="layout-dashboard"></i>

                    Dashboard

                </a>

                <!-- MASTER -->
                <p class="text-blue-300 text-sm px-2 pt-5 pb-2 uppercase tracking-widest">
                    Master Data
                </p>

                <!-- ACTIVE -->
                <a href="{{ route('vansales') }}"
                   class="flex items-center gap-4 bg-gradient-to-r from-blue-500 to-cyan-400 px-5 py-4 rounded-2xl text-lg font-semibold shadow-lg shadow-blue-500/20">

                    <i data-lucide="truck"></i>

                    Van Sales

                </a>

                <a href="{{ route('stok') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                    <i data-lucide="warehouse"></i>

                    Stok Gudang

                </a>

                <!-- BARANG MASUK -->
                <p class="text-blue-300 text-sm px-2 pt-5 pb-2 uppercase tracking-widest">
                    Barang Masuk
                </p>

                <a href="{{ route('barang.masuk.pabrik') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                    <i data-lucide="factory"></i>

                    Dari Pabrik

                </a>

                <a href="{{ route('barang.masuk.vansales') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                    <i data-lucide="rotate-ccw"></i>

                    Dari Van Sales

                </a>

                <!-- BARANG KELUAR -->
                <p class="text-blue-300 text-sm px-2 pt-5 pb-2 uppercase tracking-widest">
                    Barang Keluar
                </p>

                <a href="{{ route('barang.keluar.distribusi') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                    <i data-lucide="send"></i>

                    Distribusi Van Sales

                </a>

                <a href="{{ route('barang.keluar.pabrik') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                    <i data-lucide="undo-2"></i>

                    Kirim ke Pabrik

                </a>

            </div>

        </div>

        <!-- USER -->
        <div class="p-6 border-t border-blue-700/40">

            <div class="bg-white/10 rounded-2xl p-4 flex items-center gap-4 backdrop-blur">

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
        <header class="bg-white/90 backdrop-blur sticky top-0 z-30 border-b border-slate-200">

            <div class="flex items-center justify-between px-5 lg:px-10 py-5">

                <!-- LEFT -->
                <div class="flex items-center gap-4">

                    <!-- MOBILE BUTTON -->
                    <button id="menuBtn"
                            class="lg:hidden w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center">

                        <i data-lucide="menu" class="w-6 h-6"></i>

                    </button>

                    <div>

                        <h1 class="text-2xl lg:text-4xl font-bold text-slate-800">
                            Van Sales
                        </h1>

                        <p class="text-slate-500 text-sm lg:text-lg mt-1">
                            Manajemen data van sales dan distribusi pengiriman
                        </p>

                    </div>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <section class="p-5 lg:p-10">

            <!-- SUCCESS -->
            @if(session('success'))

                <div class="mb-6 bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl">
                    {{ session('success') }}
                </div>

            @endif

            <!-- FORM -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 mb-8">

                <div class="flex items-center justify-between mb-8">

                    <div>

                        <h2 class="text-2xl font-bold text-slate-800">
                            Tambah Van Sales
                        </h2>

                        <p class="text-slate-500 mt-1">
                            Tambahkan data van sales aktif
                        </p>

                    </div>

                    <div class="hidden lg:flex w-16 h-16 rounded-2xl bg-blue-100 items-center justify-center">

                        <i data-lucide="truck" class="w-8 h-8 text-blue-600"></i>

                    </div>

                </div>

                <form action="{{ route('vansales.store') }}" method="POST">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

                        <!-- NAMA VAN SALES -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Nama Van Sales
                            </label>

                            <input type="text"
                                   name="nama_van_sales"
                                   placeholder="Masukkan nama van sales"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- DRIVER -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Nama Driver
                            </label>

                            <input type="text"
                                   name="nama_driver"
                                   placeholder="Masukkan nama driver"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- KENDARAAN -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Nomor Kendaraan
                            </label>

                            <input type="text"
                                   name="no_kendaraan"
                                   placeholder="Contoh BP 1234 XX"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- WILAYAH -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Wilayah
                            </label>

                            <input type="text"
                                   name="wilayah"
                                   placeholder="Contoh Batam Center"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-8 flex justify-end">

                        <button type="submit"
                                class="bg-gradient-to-r from-blue-600 to-cyan-400 hover:scale-[1.02] transition text-white px-8 py-4 rounded-2xl font-semibold flex items-center gap-3 shadow-lg">

                            <i data-lucide="save"></i>

                            Simpan Van Sales

                        </button>

                    </div>

                </form>

            </div>

            <!-- TABLE -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

                <!-- HEADER -->
                <div class="p-6 border-b border-slate-100">

                    <h2 class="text-2xl font-bold text-slate-800">
                        Data Van Sales
                    </h2>

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[900px]">

                        <thead class="bg-slate-50 border-y border-slate-200">

                        <tr>

                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">No</th>

                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                                Nama Van Sales
                            </th>

                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                                Kendaraan
                            </th>

                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                                Driver
                            </th>

                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                                Wilayah
                            </th>

                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">
                                Status
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($data as $item)

                            <tr class="border-b hover:bg-slate-50 transition">

                                <td class="px-6 py-5">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-5 font-medium text-slate-800">
                                    {{ $item->nama_van_sales }}
                                </td>

                                <td class="px-6 py-5">
                                    {{ $item->no_kendaraan }}
                                </td>

                                <td class="px-6 py-5">
                                    {{ $item->nama_driver }}
                                </td>

                                <td class="px-6 py-5">
                                    {{ $item->wilayah }}
                                </td>

                                <td class="px-6 py-5">

                                    @if($item->status == 'Aktif')

                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                                            Aktif
                                        </span>

                                    @elseif($item->status == 'Perjalanan')

                                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-medium">
                                            Perjalanan
                                        </span>

                                    @else

                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-medium">
                                            Nonaktif
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-10 text-slate-500">
                                    Belum ada data van sales
                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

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

</script>

</body>
</html> 