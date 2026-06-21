<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-100 font-[Poppins]">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white flex flex-col justify-between shadow-2xl shrink-0">
        <div>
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
            <div class="p-5 space-y-3">
                <!-- DASHBOARD -->
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition
                          {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 font-semibold shadow-lg' : 'hover:bg-white/10' }}">
                    <i data-lucide="layout-dashboard"></i> Dashboard
                </a>

                <!-- DATA STAFF -->
                <a href="{{ route('staff') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition
                          {{ request()->routeIs('staff') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 font-semibold shadow-lg' : 'hover:bg-white/10' }}">
                    <i data-lucide="users"></i> Data Staff
                </a>

                <!-- VAN SALES -->
                <a href="{{ route('vansales') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition
                          {{ request()->routeIs('vansales') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 font-semibold shadow-lg' : 'hover:bg-white/10' }}">
                    <i data-lucide="truck"></i> Van Sales
                </a>

                <!-- STOK GUDANG -->
                <a href="{{ route('stok') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition
                          {{ request()->routeIs('stok') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 font-semibold shadow-lg' : 'hover:bg-white/10' }}">
                    <i data-lucide="warehouse"></i> Stok Gudang
                </a>

                <!-- DISTRIBUSI -->
                <a href="{{ route('admin.distribusi') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition
                          {{ request()->routeIs('admin.distribusi') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 font-semibold shadow-lg' : 'hover:bg-white/10' }}">
                    <i data-lucide="send"></i> Distribusi
                </a>

                <!-- LAPORAN -->
                <a href="{{ route('laporan.van-sales') }}"
                   class="flex items-center gap-4 px-5 py-4 rounded-2xl transition
                          {{ request()->routeIs('laporan.van-sales') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 font-semibold shadow-lg' : 'hover:bg-white/10' }}">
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
    <main class="flex-1 p-8 overflow-y-auto overflow-x-auto">
        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">Van Sales</h1>
                <p class="text-slate-500 mt-2">Manajemen data van sales dan cetak laporan distribusi</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl flex items-center gap-3">
                <i data-lucide="badge-check" class="w-6 h-6"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-2xl">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM TAMBAH VAN SALES -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 lg:p-8 mb-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Tambah Van Sales</h2>
                    <p class="text-slate-500 mt-1">Tambahkan data van sales aktif</p>
                </div>
                <div class="hidden lg:flex w-16 h-16 rounded-2xl bg-blue-100 items-center justify-center">
                    <i data-lucide="truck" class="w-8 h-8 text-blue-600"></i>
                </div>
            </div>
            <form action="{{ route('vansales.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-slate-700 font-semibold mb-2">Nama Van Sales</label>
                        <input type="text" name="nama_van_sales" value="{{ old('nama_van_sales') }}" placeholder="Masukkan nama van sales" class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
                    </div>
                    <div>
                        <label class="block text-slate-700 font-semibold mb-2">Nama Driver</label>
                        <input type="text" name="nama_driver" value="{{ old('nama_driver') }}" placeholder="Masukkan nama driver" class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
                    </div>
                    <div>
                        <label class="block text-slate-700 font-semibold mb-2">Nomor Kendaraan</label>
                        <input type="text" name="no_kendaraan" value="{{ old('no_kendaraan') }}" placeholder="Contoh BP 1234 XX" class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
                    </div>
                    <div>
                        <label class="block text-slate-700 font-semibold mb-2">Wilayah</label>
                        <input type="text" name="wilayah" value="{{ old('wilayah') }}" placeholder="Contoh Batam Center" class="w-full bg-slate-100 border border-slate-200 rounded-2xl px-5 py-4">
                    </div>
                </div>
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-cyan-400 hover:scale-[1.02] transition text-white px-8 py-4 rounded-2xl font-semibold flex items-center gap-3 shadow-lg">
                        <i data-lucide="save"></i> Simpan Van Sales
                    </button>
                </div>
            </form>
        </div>

        <!-- TABLE DATA VAN SALES -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="text-2xl font-bold text-slate-800">Data Van Sales</h2>
                <p class="text-slate-500 mt-1">Daftar driver van sales aktif</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1200px]">
                    <thead class="bg-slate-50 border-y border-slate-200">
                        <tr>
                            <th class="text-left px-6 py-5">No</th>
                            <th class="text-left px-6 py-5">Nama Van Sales</th>
                            <th class="text-left px-6 py-5">No.Kendaraan</th>
                            <th class="text-left px-6 py-5">Driver</th>
                            <th class="text-left px-6 py-5">Wilayah</th>
                            <th class="text-left px-6 py-5">Status</th>
                            <th class="text-center px-6 py-5">Cetak PDF</th>
                            <th class="text-center px-6 py-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-5">{{ $loop->iteration }}</td>
                            <td class="px-6 py-5 font-medium">{{ $item->nama_van_sales }}</td>
                            <td class="px-6 py-5">{{ $item->no_kendaraan }}</td>
                            <td class="px-6 py-5">{{ $item->nama_driver }}</td>
                            <td class="px-6 py-5">{{ $item->wilayah }}</td>
                            <td class="px-6 py-5">
                                @if($item->status == 'Aktif') <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">Aktif</span>
                                @elseif($item->status == 'Perjalanan') <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm">Perjalanan</span>
                                @else <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm">Nonaktif</span>
                                @endif
                            </td>
                            <!-- CETAK PDF -->
                            <td class="px-6 py-5">
                                <form action="{{ route('vansales.laporan') }}" method="GET" class="flex items-center gap-3 justify-center">
                                    <input type="hidden" name="van_sales_id" value="{{ $item->id }}">
                                    <input type="date" name="tanggal" required class="border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-red-400">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2 transition">
                                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak
                                    </button>
                                </form>
                            </td>
                            <!-- TOMBOL HAPUS -->
                            <td class="px-6 py-5 text-center">
                                <form action="{{ route('vansales.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data van sales ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-600 p-2 rounded-xl transition">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center py-16 text-slate-400">Belum ada data van sales</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
    lucide.createIcons();
    const profileButton = document.getElementById('profileButton');
    const profileDropdown = document.getElementById('profileDropdown');
    if (profileButton && profileDropdown) {
        profileButton.addEventListener('click', function(e) { 
            e.stopPropagation(); 
            profileDropdown.classList.toggle('hidden'); 
        });
        window.addEventListener('click', function(e) { 
            if (!profileButton.contains(e.target) && !profileDropdown.contains(e.target)) 
                profileDropdown.classList.add('hidden'); 
        });
    }
</script>
</body>
</html>