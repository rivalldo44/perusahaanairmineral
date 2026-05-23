<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Barang Keluar - SI Distribusi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-slate-100 font-[Poppins]">

<div class="flex min-h-screen">

    <!-- OVERLAY -->
    <div id="overlay" class="fixed inset-0 bg-black/40 hidden z-40 lg:hidden"></div>

    <!-- SIDEBAR -->
    <aside id="sidebar"
        class="fixed lg:static w-72 h-screen bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition">

        <div>
            <div class="p-8 border-b border-blue-700/40">
                <h1 class="text-2xl font-bold">SI Distribusi</h1>
                <p class="text-blue-200">Air Minum</p>
            </div>

            <div class="p-5 space-y-2">
                <a href="#" class="block px-4 py-3 rounded-xl hover:bg-white/10">Dashboard</a>
                <a href="#" class="block px-4 py-3 rounded-xl hover:bg-white/10">Van Sales</a>
                <a href="#" class="block px-4 py-3 rounded-xl hover:bg-white/10">Stok</a>
                <a href="#" class="block px-4 py-3 rounded-xl hover:bg-white/10">Barang Masuk</a>

                <a href="#" class="block px-4 py-3 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-400 font-semibold">
                    Barang Keluar
                </a>
            </div>
        </div>

        <div class="p-6 border-t border-blue-700/40">
            <p>Admin</p>
            <small class="text-blue-200">admin@system.com</small>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="flex-1">

        <!-- TOPBAR -->
        <header class="bg-white px-6 py-4 flex justify-between items-center border-b">

            <button id="menuBtn" class="lg:hidden">
                <i data-lucide="menu"></i>
            </button>

            <h1 class="font-bold text-xl">Barang Keluar</h1>

            <div class="flex items-center gap-3">
                <i data-lucide="bell"></i>
                <div class="w-10 h-10 bg-blue-500 text-white flex items-center justify-center rounded-full">AD</div>
            </div>

        </header>

        <!-- CONTENT -->
        <section class="p-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold">Barang Keluar</h2>
                    <p class="text-gray-500">Manajemen distribusi produk</p>
                </div>

                <button class="bg-blue-500 text-white px-4 py-2 rounded-xl">
                    + Tambah Barang Keluar
                </button>
            </div>

            <!-- CARDS -->
            <div class="grid md:grid-cols-4 gap-4 mb-6">

                <div class="bg-white p-4 rounded-xl shadow">
                    <p class="text-gray-500">Hari Ini</p>
                    <h2 class="text-2xl font-bold">1,245</h2>
                </div>

                <div class="bg-white p-4 rounded-xl shadow">
                    <p class="text-gray-500">Van Sales</p>
                    <h2 class="text-2xl font-bold">985</h2>
                </div>

                <div class="bg-white p-4 rounded-xl shadow">
                    <p class="text-gray-500">Galon Kosong</p>
                    <h2 class="text-2xl font-bold">260</h2>
                </div>

                <div class="bg-white p-4 rounded-xl shadow">
                    <p class="text-gray-500">Selesai</p>
                    <h2 class="text-2xl font-bold">1,110</h2>
                </div>

            </div>

            <!-- FORM -->
            <div class="bg-white p-6 rounded-xl shadow mb-6">

                <div class="grid md:grid-cols-5 gap-4 mb-4">

                    <select class="border p-2 rounded">
                        <option>Nama Van Sales</option>
                    </select>

                    <select class="border p-2 rounded">
                        <option>Trip</option>
                    </select>

                    <input type="number" placeholder="Jumlah" class="border p-2 rounded">

                    <input type="date" class="border p-2 rounded">

                    <input type="time" class="border p-2 rounded">

                </div>

                <input type="text" placeholder="Keterangan" class="border p-2 rounded w-full mb-4">

                <div class="flex justify-end gap-2">
                    <button class="bg-gray-200 px-4 py-2 rounded">Reset</button>
                    <button class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                </div>

            </div>

            <!-- TABLE -->
            <div class="bg-white p-6 rounded-xl shadow">

                <input type="text" placeholder="Cari..." class="border p-2 rounded mb-4 w-1/3">

                <table class="w-full text-left">

                    <thead>
                        <tr class="border-b">
                            <th>No</th>
                            <th>Jenis</th>
                            <th>Van Sales</th>
                            <th>Trip</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr class="border-b">
                            <td>1</td>
                            <td><span class="bg-blue-100 text-blue-600 px-2 py-1 rounded">Van Sales</span></td>
                            <td>VS01</td>
                            <td>Trip 1</td>
                            <td>120</td>
                            <td>24 Mei</td>
                            <td><span class="bg-green-100 text-green-600 px-2 py-1 rounded">Selesai</span></td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td><span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded">Kosong</span></td>
                            <td>-</td>
                            <td>-</td>
                            <td>200</td>
                            <td>23 Mei</td>
                            <td><span class="bg-red-100 text-red-600 px-2 py-1 rounded">Pending</span></td>
                        </tr>

                    </tbody>

                </table>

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