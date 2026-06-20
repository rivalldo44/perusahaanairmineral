<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Gudang - Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-slate-100 font-[Poppins] overflow-x-hidden">

<div class="flex w-full min-h-screen">

    <!-- SIDEBAR (sama seperti dashboard admin) -->
    <aside class="w-72 bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white min-h-screen flex flex-col justify-between shadow-2xl">
        <div>
            <!-- LOGO -->
            <div class="p-8 border-b border-white/10">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/10 flex items-center justify-center">
                        <i data-lucide="droplets" class="w-8 h-8 text-cyan-300"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold">Mindy Bio</h1>
                        <p class="text-blue-200 text-sm">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- MENU -->
            <div class="p-5 space-y-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="layout-dashboard"></i> Dashboard
                </a>
                <a href="{{ route('staff') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="users"></i> Data Staff
                </a>
                <a href="{{ route('vansales') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="truck"></i> Van Sales
                </a>
                <!-- Menu Stok Gudang (aktif) -->
                <a href="{{ route('admin.stok') }}" class="flex items-center gap-4 bg-gradient-to-r from-blue-500 to-cyan-400 px-5 py-4 rounded-2xl font-semibold shadow-lg">
                    <i data-lucide="warehouse"></i> Stok Gudang
                </a>
                <a href="{{ route('admin.distribusi') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="send"></i> Distribusi
                </a>
                <a href="#" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="file-text"></i> Laporan
                </a>
            </div>
        </div>

        <!-- PROFILE -->
        <div class="p-6 border-t border-white/10 relative">
            <button id="profileButton" class="w-full bg-white/10 hover:bg-white/20 rounded-2xl p-4 flex items-center gap-4 transition">
                <div class="w-14 h-14 rounded-full bg-gradient-to-r from-cyan-400 to-blue-500 flex items-center justify-center font-bold text-xl">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>
                <div class="text-left">
                    <h2 class="font-semibold">{{ Auth::user()->nama }}</h2>
                    <p class="text-blue-200 text-sm">{{ Auth::user()->email }}</p>
                </div>
            </button>

            <!-- DROPDOWN -->
            <div id="profileDropdown" class="hidden absolute bottom-24 left-6 right-6 bg-white rounded-2xl shadow-2xl overflow-hidden z-50">
                <div class="p-5 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800">{{ Auth::user()->nama }}</h3>
                    <p class="text-slate-500 text-sm mt-1">{{ Auth::user()->email }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-5 py-4 text-red-600 hover:bg-red-50 transition font-medium">
                        <i data-lucide="log-out" class="w-5 h-5"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8 overflow-hidden">

        <!-- HEADER PAGE (sesuai stok staff) -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">Stok Gudang  </h1>
                <p class="text-slate-500 mt-2">Monitoring stok galon dan riwayat barang masuk</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('barang.masuk.pabrik') }}" class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white px-5 py-3 rounded-2xl shadow-lg hover:scale-[1.02] transition flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    Tambah Barang Masuk
                </a>
            </div>
        </div>

        <!-- CARD STOK (sama persis dengan stok staff) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            <!-- GALON ISI -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl transition duration-300">
                <div class="flex items-center justify-between mb-5">
                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center">
                        <i data-lucide="droplets" class="w-7 h-7 text-green-600"></i>
                    </div>
                    <span class="bg-green-50 text-green-600 px-3 py-1 rounded-full text-sm font-medium">Tersedia</span>
                </div>
                <p class="text-slate-500 text-lg">Galon Isi</p>
                <h2 class="text-4xl font-bold text-slate-800 mt-2">{{ number_format($galonIsi) }}</h2>
            </div>

            <!-- GALON KOSONG -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl transition duration-300">
                <div class="flex items-center justify-between mb-5">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center">
                        <i data-lucide="package-check" class="w-7 h-7 text-blue-600"></i>
                    </div>
                    <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-sm font-medium">Gudang</span>
                </div>
                <p class="text-slate-500 text-lg">Galon Kosong</p>
                <h2 class="text-4xl font-bold text-slate-800 mt-2">{{ number_format($galonKosong) }}</h2>
            </div>

            <!-- GALON RUSAK -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl transition duration-300">
                <div class="flex items-center justify-between mb-5">
                    <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center">
                        <i data-lucide="alert-triangle" class="w-7 h-7 text-red-600"></i>
                    </div>
                    <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-sm font-medium">Rusak</span>
                </div>
                <p class="text-slate-500 text-lg">Galon Rusak</p>
                <h2 class="text-4xl font-bold text-slate-800 mt-2">{{ number_format($galonRusak) }}</h2>
            </div>

            <!-- GALON MEREK LAIN -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-xl transition duration-300">
                <div class="flex items-center justify-between mb-5">
                    <div class="w-14 h-14 rounded-2xl bg-orange-100 flex items-center justify-center">
                        <i data-lucide="archive" class="w-7 h-7 text-orange-600"></i>
                    </div>
                    <span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">Supplier</span>
                </div>
                <p class="text-slate-500 text-lg">Galon Merek Lain</p>
                <h2 class="text-4xl font-bold text-slate-800 mt-2">{{ number_format($galonMerekLain) }}</h2>
            </div>
        </div>

        <!-- TABLE RIWAYAT BARANG MASUK (sama persis dengan stok staff) -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 p-6 border-b border-slate-100">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Riwayat Barang Masuk</h2>
                    <p class="text-slate-500 text-sm mt-1">Data stok barang masuk dari supplier dan pabrik</p>
                </div>
                <!-- SEARCH -->
                <div class="relative w-full lg:w-80">
                    <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                    <input type="text" placeholder="Cari supplier..." class="w-full bg-slate-100 border border-slate-200 rounded-2xl pl-12 pr-4 py-3 outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px]">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-slate-500 text-sm uppercase">
                            <th class="px-6 py-4 font-semibold">No</th>
                            <th class="px-6 py-4 font-semibold">Tanggal</th>
                            <th class="px-6 py-4 font-semibold">Supplier</th>
                            <th class="px-6 py-4 font-semibold">No Polisi</th>
                            <th class="px-6 py-4 font-semibold">Jumlah</th>
                            <th class="px-6 py-4 font-semibold">Staff</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($barangMasuk as $item)
                        <tr class="hover:bg-slate-50 transition duration-200">
                            <td class="px-6 py-5">{{ $loop->iteration }}</td>
                            <td class="px-6 py-5">{{ $item->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-5 font-medium">{{ $item->supplier }}</td>
                            <td class="px-6 py-5">{{ $item->no_bp }}</td>
                            <td class="px-6 py-5">
                                <span class="font-semibold text-blue-600">{{ number_format($item->jumlah_galon) }}</span> Galon
                            </td>
                            <td class="px-6 py-5">{{ $item->staff_pemeriksa }}</td>
                            <td class="px-6 py-5">
                                <span class="bg-green-100 text-green-600 px-4 py-2 rounded-xl text-sm font-medium">{{ $item->status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-16 text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i data-lucide="inbox" class="w-16 h-16 mb-4 text-slate-300"></i>
                                    <p class="text-lg font-medium">Belum ada data barang masuk</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script>
    lucide.createIcons();

    // Profile dropdown toggle
    const profileButton = document.getElementById('profileButton');
    const profileDropdown = document.getElementById('profileDropdown');
    if (profileButton && profileDropdown) {
        profileButton.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });
        window.addEventListener('click', function (e) {
            if (!profileButton.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
        });
    }
</script>

</body>
</html>