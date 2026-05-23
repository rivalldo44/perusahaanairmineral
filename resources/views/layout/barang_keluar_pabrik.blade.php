<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kirim Galon ke Pabrik</title>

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

                <!-- ACTIVE -->
                <a href="{{ route('barang.keluar.pabrik') }}"
                   class="flex items-center gap-4 bg-gradient-to-r from-blue-500 to-cyan-400 px-5 py-4 rounded-2xl text-lg font-semibold shadow-lg">

                    <i data-lucide="undo-2"></i>

                    Kirim ke Pabrik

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

                    <button id="menuBtn"
                            class="lg:hidden w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center">

                        <i data-lucide="menu" class="w-6 h-6"></i>

                    </button>

                    <div>

                        <h1 class="text-2xl lg:text-4xl font-bold text-slate-800">
                            Kirim Galon ke Pabrik
                        </h1>

                        <p class="text-slate-500 text-sm lg:text-lg mt-1">
                            Pengiriman galon kosong kembali ke pabrik
                        </p>

                    </div>

                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <section class="p-5 lg:p-10">

            <!-- FORM -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 mb-8">

                <div class="flex items-center justify-between mb-8">

                    <div>

                        <h2 class="text-2xl font-bold text-slate-800">
                            Form Pengiriman ke Pabrik
                        </h2>

                        <p class="text-slate-500 mt-1">
                            Input data pengiriman galon kosong
                        </p>

                    </div>

                    <div class="hidden lg:flex w-16 h-16 rounded-2xl bg-orange-100 items-center justify-center">

                        <i data-lucide="factory" class="w-8 h-8 text-orange-600"></i>

                    </div>

                </div>

                <form action="#" method="POST">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                        <!-- SURAT JALAN -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Nomor Surat Jalan
                            </label>

                            <input type="text"
                                   placeholder="Masukkan surat jalan"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- NOMOR BP -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Nomor BP Kendaraan
                            </label>

                            <input type="text"
                                   placeholder="Contoh BP 1234 XX"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- SUPIR -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Nama Supir
                            </label>

                            <input type="text"
                                   placeholder="Masukkan nama supir"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- JUMLAH -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Jumlah Galon Kosong
                            </label>

                            <input type="number"
                                   placeholder="Masukkan jumlah galon"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- JAM -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Jam Pengiriman
                            </label>

                            <input type="time"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                        <!-- STAFF -->
                        <div>

                            <label class="block text-slate-700 font-medium mb-3">
                                Staff Gudang
                            </label>

                            <input type="text"
                                   placeholder="Nama staff"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-blue-500">

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div class="mt-8 flex justify-end">

                        <button type="submit"
                                class="bg-gradient-to-r from-orange-500 to-amber-500 hover:scale-[1.02] transition text-white px-8 py-4 rounded-2xl font-semibold flex items-center gap-3 shadow-lg">

                            <i data-lucide="save"></i>

                            Simpan Pengiriman

                        </button>

                    </div>

                </form>

            </div>

            <!-- TABLE -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

                <div class="p-6 border-b border-slate-100">

                    <h2 class="text-2xl font-bold text-slate-800">
                        Riwayat Pengiriman ke Pabrik
                    </h2>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1000px]">

                        <thead class="bg-slate-50 border-y border-slate-200">

                        <tr>

                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">No</th>
                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">Tanggal</th>
                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">Surat Jalan</th>
                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">Nomor BP</th>
                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">Supir</th>
                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">Jumlah</th>
                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">Jam</th>
                            <th class="text-left px-6 py-5 text-slate-600 font-semibold">Staff</th>

                        </tr>

                        </thead>

                        <tbody>

                        <tr class="border-b hover:bg-slate-50 transition">

                            <td class="px-6 py-5">1</td>
                            <td class="px-6 py-5">08 Mei 2026</td>
                            <td class="px-6 py-5">SJ-PAB-001</td>
                            <td class="px-6 py-5">BP 8123 XX</td>
                            <td class="px-6 py-5 font-medium text-slate-800">Rahmat Hidayat</td>
                            <td class="px-6 py-5">450 Galon</td>
                            <td class="px-6 py-5">13:00</td>
                            <td class="px-6 py-5">Budi</td>

                        </tr>

                        <tr class="border-b hover:bg-slate-50 transition">

                            <td class="px-6 py-5">2</td>
                            <td class="px-6 py-5">08 Mei 2026</td>
                            <td class="px-6 py-5">SJ-PAB-002</td>
                            <td class="px-6 py-5">BP 9090 YY</td>
                            <td class="px-6 py-5 font-medium text-slate-800">Doni Saputra</td>
                            <td class="px-6 py-5">320 Galon</td>
                            <td class="px-6 py-5">15:30</td>
                            <td class="px-6 py-5">Andi</td>

                        </tr>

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