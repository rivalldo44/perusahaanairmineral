<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distribusi Barang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-slate-100 font-[Poppins] overflow-x-hidden">

<div class="flex w-full min-h-screen">

    <!-- SIDEBAR (sama persis dengan dashboard) -->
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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="layout-dashboard"></i> Dashboard
                </a>
                <a href="{{ route('staff') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('staff*') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="users"></i> Data Staff
                </a>
                <a href="{{ route('vansales') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('vansales*') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="truck"></i> Van Sales
                </a>
                <a href="{{ route('admin.stok') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('admin.stok') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="warehouse"></i> Stok Gudang
                </a>
                <a href="{{ route('admin.distribusi') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl {{ request()->routeIs('admin.distribusi') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : 'hover:bg-white/10' }}">
                    <i data-lucide="send"></i> Distribusi
                </a>
                <a href="{{ route('laporan.van-sales') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('laporan.van-sales') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="file-text"></i> Laporan
                </a>
            </div>
        </div>

        <!-- PROFILE DROPDOWN -->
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

            <!-- DROPDOWN MENU -->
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

    <!-- MAIN CONTENT (DISTRIBUSI) -->
    <main class="flex-1 p-8 overflow-hidden">

        <!-- HEADER & FILTER -->
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-5 mb-8">
            <div>
                <h1 class="text-4xl font-bold text-slate-800">Distribusi Barang</h1>
                <p class="text-slate-500 mt-2">Monitoring histori distribusi barang masuk dan keluar</p>
            </div>

            <!-- FILTER TANGGAL -->
            <form method="GET" action="{{ route('admin.distribusi') }}" class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 flex items-center gap-4">
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="border border-slate-200 rounded-xl px-4 py-3">
                <button type="submit" class="bg-blue-600 text-white px-5 py-3 rounded-xl hover:bg-blue-700 transition">Tampilkan</button>
            </form>
        </div>

        <!-- CARD STATISTIK (tetap sesuai controller) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <p class="text-slate-500">Barang Masuk</p>
                <h2 class="text-4xl font-bold mt-3 text-green-600">{{ number_format($barangMasuk ?? 0) }}</h2>
                <p class="text-sm text-slate-400 mt-2">Galon</p>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <p class="text-slate-500">Barang Keluar</p>
                <h2 class="text-4xl font-bold mt-3 text-red-500">{{ number_format($barangKeluar ?? 0) }}</h2>
                <p class="text-sm text-slate-400 mt-2">Galon</p>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <p class="text-slate-500">Retur Van Sales</p>
                <h2 class="text-4xl font-bold mt-3 text-blue-600">{{ number_format($returVanSales ?? 0) }}</h2>
                <p class="text-sm text-slate-400 mt-2">Galon</p>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <p class="text-slate-500">Kirim Pabrik</p>
                <h2 class="text-4xl font-bold mt-3 text-orange-500">{{ number_format($kirimPabrik ?? 0) }}</h2>
                <p class="text-sm text-slate-400 mt-2">Galon</p>
            </div>
        </div>

        <!-- TABEL HISTORI (menampilkan data dari BarangKeluarDistribusi & BarangMasukVanSales) -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="text-2xl font-bold text-slate-800">Histori Aktivitas</h2>
                <p class="text-slate-500 text-sm mt-1">Menampilkan data distribusi (Berangkat) dan retur (Selesai)</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">Tanggal & Jam</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">Van Sales</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">Surat Jalan</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">Trip</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">Jumlah (Galon)</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">Status</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histori as $item)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                <td class="px-6 py-5">{{ $item['tanggal_jam'] ?? $item['jam'] ?? '-' }}</td>
                                <td class="px-6 py-5">{{ $item['van_sales'] ?? '-' }}</td>
                                <td class="px-6 py-5 font-mono text-sm">{{ $item['surat_jalan'] ?? '-' }}</td>
                                <td class="px-6 py-5">{{ $item['trip'] ?? '-' }}</td>
                                <td class="px-6 py-5 font-semibold">{{ number_format($item['jumlah']) }} Galon</td>
                                <td class="px-6 py-5">
                                    @if(($item['status'] ?? '') == 'Berangkat')
                                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-medium">Berangkat</span>
                                    @elseif(($item['status'] ?? '') == 'Selesai')
                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">Selesai</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-sm">{{ $item['status'] ?? '-' }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5">{{ $item['petugas'] ?? '-' }}</td>
                             </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-10 text-slate-500">Tidak ada data distribusi atau retur pada tanggal ini</td>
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

    profileButton.addEventListener('click', function (e) {
        e.stopPropagation();
        profileDropdown.classList.toggle('hidden');
    });

    window.addEventListener('click', function (e) {
        if (!profileButton.contains(e.target) && !profileDropdown.contains(e.target)) {
            profileDropdown.classList.add('hidden');
        }
    });
</script>

</body>
</html>