<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Staff</title>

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
                <a href="{{ route('staff') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl {{ request()->routeIs('staff*') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : 'hover:bg-white/10' }}">
                    <i data-lucide="users"></i> Data Staff
                </a>
                <a href="{{ route('vansales') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('vansales*') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="truck"></i> Van Sales
                </a>
                <a href="{{ route('admin.stok') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('admin.stok') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="warehouse"></i> Stok Gudang
                </a>
                <a href="{{ route('admin.distribusi') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('admin.distribusi') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="send"></i> Distribusi
                </a>
                <a href="{{ route('laporan.van-sales') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('laporan.van-sales') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="file-text"></i> Laporan
                </a>
            </div>
        </div>

        <!-- PROFILE DROPDOWN (sama seperti dashboard) -->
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

    <!-- MAIN CONTENT (MANAJEMEN STAFF) -->
    <main class="flex-1 p-8 overflow-hidden">

        <!-- HEADER & TOMBOL TAMBAH -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-4xl font-bold text-slate-800">Data Staff</h1>
                <p class="text-slate-500 mt-2">Kelola seluruh data staff gudang</p>
            </div>
            <a href="{{ route('staff.create') }}" 
               class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white px-6 py-4 rounded-2xl font-semibold shadow-lg hover:scale-[1.02] transition inline-flex items-center gap-2">
                <i data-lucide="plus" class="w-5 h-5"></i> Tambah Staff
            </a>
        </div>

        <!-- ALERT SUKSES -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-700 px-5 py-4 rounded-2xl border-l-4 border-green-500">
                {{ session('success') }}
            </div>
        @endif

        <!-- TABEL STAFF -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px]">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-5 text-left font-semibold text-slate-700">Nama</th>
                            <th class="px-6 py-5 text-left font-semibold text-slate-700">NIK</th>
                            <th class="px-6 py-5 text-left font-semibold text-slate-700">Jabatan</th>
                            <th class="px-6 py-5 text-left font-semibold text-slate-700">No HP</th>
                            <th class="px-6 py-5 text-left font-semibold text-slate-700">Status</th>
                            <th class="px-6 py-5 text-center font-semibold text-slate-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staff as $item)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-cyan-400 text-white flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($item->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-slate-800">{{ $item->nama }}</h3>
                                            <p class="text-slate-400 text-sm">{{ $item->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-slate-700">{{ $item->nik }}</td>
                                <td class="px-6 py-5 text-slate-700">{{ $item->jabatan }}</td>
                                <td class="px-6 py-5 text-slate-700">{{ $item->no_hp }}</td>
                                <td class="px-6 py-5">
                                    @if($item->status == 'Aktif')
                                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">Aktif</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-medium">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('staff.edit', $item->id) }}" 
                                           class="text-blue-600 hover:text-blue-800 transition" 
                                           title="Edit Staff">
                                            <i data-lucide="edit" class="w-5 h-5"></i>
                                        </a>
                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('staff.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus staff {{ $item->nama }}? Data akan dihapus permanen.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Hapus">
                                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-slate-400">
                                    Belum ada data staff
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