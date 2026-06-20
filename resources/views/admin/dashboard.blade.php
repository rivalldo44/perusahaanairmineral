<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-slate-100 font-[Poppins] overflow-x-hidden">

<div class="flex w-full min-h-screen">

    <!-- SIDEBAR -->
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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 bg-gradient-to-r from-blue-500 to-cyan-400 px-5 py-4 rounded-2xl font-semibold shadow-lg">
                    <i data-lucide="layout-dashboard"></i> Dashboard
                </a>
                <a href="{{ route('staff') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="users"></i> Data Staff
                </a>
                <a href="{{ route('vansales') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="truck"></i> Van Sales
                </a>
                <a href="{{ route('admin.stok') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="warehouse"></i> Stok Gudang
                </a>
                <a href="{{ route('admin.distribusi') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
                    <i data-lucide="send"></i> Distribusi
                </a>
                <a href="{{ route('laporan.van-sales') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition">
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

        <!-- DATE & INFO -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">Dashboard Admin</h1>
                <p class="text-slate-500 text-base lg:text-lg mt-2">Monitoring distribusi dan stok galon hari ini 👋</p>
                <p class="text-slate-400 text-sm mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <div class="bg-white px-5 py-4 rounded-3xl shadow-sm border border-slate-100 min-w-[170px]">
                    <p class="text-slate-500 text-sm">Total Staff</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalStaff }}</h3>
                </div>
                <div class="bg-white px-5 py-4 rounded-3xl shadow-sm border border-slate-100 min-w-[170px]">
                    <p class="text-slate-500 text-sm">Total Van Sales</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalVanSales }}</h3>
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
            <div class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition duration-300 border border-slate-100">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center">
                        <i data-lucide="droplets" class="w-8 h-8 text-blue-600"></i>
                    </div>
                    <span class="text-sm bg-blue-50 text-blue-600 px-3 py-1 rounded-full font-medium">Ready</span>
                </div>
                <p class="text-slate-500 text-lg">Stok Galon Isi</p>
                <h2 class="text-4xl font-bold mt-2 text-slate-800">{{ number_format($galonIsi) }}</h2>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition duration-300 border border-slate-100">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center">
                        <i data-lucide="package-check" class="w-8 h-8 text-green-600"></i>
                    </div>
                    <span class="text-sm bg-green-50 text-green-600 px-3 py-1 rounded-full font-medium">Gudang</span>
                </div>
                <p class="text-slate-500 text-lg">Galon Kosong</p>
                <h2 class="text-4xl font-bold mt-2 text-slate-800">{{ number_format($galonKosong) }}</h2>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition duration-300 border border-slate-100">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-red-100 flex items-center justify-center">
                        <i data-lucide="alert-triangle" class="w-8 h-8 text-red-600"></i>
                    </div>
                    <span class="text-sm bg-red-50 text-red-600 px-3 py-1 rounded-full font-medium">Warning</span>
                </div>
                <p class="text-slate-500 text-lg">Galon Rusak</p>
                <h2 class="text-4xl font-bold mt-2 text-slate-800">{{ number_format($galonRusak) }}</h2>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-xl transition duration-300 border border-slate-100">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center">
                        <i data-lucide="archive" class="w-8 h-8 text-orange-600"></i>
                    </div>
                    <span class="text-sm bg-orange-50 text-orange-600 px-3 py-1 rounded-full font-medium">Retur</span>
                </div>
                <p class="text-slate-500 text-lg">Galon Merek Lain</p>
                <h2 class="text-4xl font-bold mt-2 text-slate-800">{{ number_format($galonMerekLain) }}</h2>
            </div>
        </div>

        <!-- QUICK ACTION -->
        <div class="mb-10">
            <h2 class="text-2xl font-bold text-slate-800 mb-5">Quick Action</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                <a href="{{ route('staff') }}" class="block bg-white rounded-3xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100">
                    <div class="flex flex-col gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                            <i data-lucide="users" class="w-7 h-7 text-black font-bold stroke-[2.5]"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-black">Data Staff</h3>
                            <p class="text-slate-500 text-sm mt-1">Kelola data staff</p>
                        </div>
                    </div>
                </a>
                <a href="{{ route('vansales') }}" class="block bg-white rounded-3xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100">
                    <div class="flex flex-col gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                            <i data-lucide="truck" class="w-7 h-7 text-black font-bold stroke-[2.5]"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-black">Van Sales</h3>
                            <p class="text-slate-500 text-sm mt-1">Monitoring armada</p>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.stok') }}" class="block bg-white rounded-3xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100">
                    <div class="flex flex-col gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                            <i data-lucide="warehouse" class="w-7 h-7 text-black font-bold stroke-[2.5]"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-black">Stok Gudang</h3>
                            <p class="text-slate-500 text-sm mt-1">Cek persediaan</p>
                        </div>
                    </div>
                </a>
                <a href="{{ route('admin.distribusi') }}" class="block bg-white rounded-3xl p-6 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100">
                    <div class="flex flex-col gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">
                            <i data-lucide="send" class="w-7 h-7 text-black font-bold stroke-[2.5]"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-black">Distribusi</h3>
                            <p class="text-slate-500 text-sm mt-1">Atur pengiriman</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- TABEL VAN SALES & STAFF -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
            <!-- Tabel Daftar Van Sales -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-2xl font-bold text-slate-800">🚛 Daftar Van Sales</h2>
                    <span class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded-full">{{ $vanSales->count() }} Terbaru</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 rounded-xl">
                            <tr>
                                <th class="text-left py-3 px-4 font-semibold text-slate-600">#</th>
                                <th class="text-left py-3 px-4 font-semibold text-slate-600">Nama Van Sales</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vanSales as $index => $vs)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                <td class="py-3 px-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-medium text-slate-700">{{ $vs->nama_van_sales }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="py-6 text-center text-slate-400">Belum ada data van sales</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel Daftar Staff -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-2xl font-bold text-slate-800">👥 Daftar Staff</h2>
                    <span class="text-sm bg-green-100 text-green-700 px-3 py-1 rounded-full">{{ $staff->count() }} Terbaru</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 rounded-xl">
                            <tr>
                                <th class="text-left py-3 px-4 font-semibold text-slate-600">#</th>
                                <th class="text-left py-3 px-4 font-semibold text-slate-600">Nama Staff</th>
                                <th class="text-left py-3 px-4 font-semibold text-slate-600">Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staff as $index => $st)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                <td class="py-3 px-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="py-3 px-4 font-medium text-slate-700">{{ $st->nama }}</td>
                                <td class="py-3 px-4 text-slate-500">{{ $st->email }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-400">Belum ada data staff</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- INFORMASI SISTEM -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
            <h2 class="text-2xl font-bold text-slate-800 mb-6">Informasi Sistem</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-50 rounded-2xl p-4">
                    <p class="text-slate-500 text-sm">Total Staff</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $totalStaff }}</h3>
                </div>
                <div class="bg-slate-50 rounded-2xl p-4">
                    <p class="text-slate-500 text-sm">Distribusi Hari Ini</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ $distribusiHariIni }}</h3>
                </div>
                <div class="bg-slate-50 rounded-2xl p-4">
                    <p class="text-slate-500 text-sm">Total Galon Isi</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ number_format($galonIsi) }}</h3>
                </div>
                <div class="bg-slate-50 rounded-2xl p-4">
                    <p class="text-slate-500 text-sm">Galon Kosong</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">{{ number_format($galonKosong) }}</h3>
                </div>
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