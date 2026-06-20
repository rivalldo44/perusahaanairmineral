<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan Galon Van Sales</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-slate-100 font-[Poppins] overflow-x-hidden">

<div class="flex w-full min-h-screen">

    <!-- SIDEBAR (sama persis) -->
    <aside class="w-72 bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white min-h-screen flex flex-col justify-between shadow-2xl">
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
                <a href="{{ route('admin.distribusi') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-white/10 transition {{ request()->routeIs('admin.distribusi') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : '' }}">
                    <i data-lucide="send"></i> Distribusi
                </a>
                <a href="{{ route('laporan.van-sales') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl {{ request()->routeIs('laporan.van-sales') ? 'bg-gradient-to-r from-blue-500 to-cyan-400 shadow-lg' : 'hover:bg-white/10' }}">
                    <i data-lucide="file-text"></i> Laporan
                </a>
            </div>
        </div>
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
    <main class="flex-1 p-8 overflow-hidden">
        <div class="max-w-7xl mx-auto bg-white rounded-xl shadow-lg p-6">
            <h1 class="text-2xl font-bold text-center mb-6">LAPORAN PENJUALAN GALON VAN SALES</h1>

            <!-- Form Filter Tanggal dan Harga -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block font-semibold text-slate-700">Tanggal</label>
                    <form method="GET" action="{{ route('laporan.van-sales') }}" class="flex gap-2">
                        <input type="date" name="tanggal" value="{{ $tanggal }}" class="border rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Tampilkan
                        </button>
                    </form>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700">Harga per Galon (Rp)</label>
                    <div class="flex gap-2">
                        <div class="flex-1">
                            <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-2 text-blue-700 text-sm">
                                <i data-lucide="info" class="w-4 h-4 inline mr-1"></i>
                                Harga saat ini: <span class="font-bold">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('laporan.van-sales') }}" class="flex gap-2">
                            @csrf
                            <input type="number" name="harga_galon" value="{{ $harga }}" step="500" class="border rounded-lg px-3 py-2 w-40 focus:ring-2 focus:ring-blue-500" required>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                Terapkan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Laporan -->
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 text-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border p-2">Van Sales</th>
                            <th class="border p-2">Kosong Kembali</th>
                            <th class="border p-2">Galon Isi Retur</th>
                            <th class="border p-2">Merek Lain</th>
                            <th class="border p-2">Gratis</th>
                            <th class="border p-2">Rusak</th>
                            <th class="border p-2">Terjual (Pelanggan Baru)</th>
                            <th class="border p-2">Qty Penjualan</th>
                            <th class="border p-2">Total Penjualan (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dataRekap as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="border p-2 font-semibold">{{ $item->nama_van_sales }}</td>
                            <td class="border p-2 text-center">{{ number_format($item->kosong ?? 0) }}</td>
                            <td class="border p-2 text-center">{{ number_format($item->isi ?? 0) }}</td>
                            <td class="border p-2 text-center">{{ number_format($item->merek_lain ?? 0) }}</td>
                            <td class="border p-2 text-center">{{ number_format($item->gratis ?? 0) }}</td>
                            <td class="border p-2 text-center">{{ number_format($item->rusak ?? 0) }}</td>
                            <td class="border p-2 text-center">{{ number_format($item->terjual ?? 0) }}</td>
                            <td class="border p-2 text-center font-bold">{{ number_format($item->qty ?? 0) }}</td>
                            <td class="border p-2 text-right">Rp {{ number_format($item->total_penjualan ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="border p-4 text-center text-gray-500">Tidak ada data pada tanggal ini</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-100 font-bold">
                        <tr>
                            <th class="border p-2 text-right">TOTAL</th>
                            <th class="border p-2 text-center">{{ number_format($totalKosong ?? 0) }}</th>
                            <th class="border p-2 text-center">{{ number_format($totalIsi ?? 0) }}</th>
                            <th class="border p-2 text-center">{{ number_format($totalMerekLain ?? 0) }}</th>
                            <th class="border p-2 text-center">{{ number_format($totalGratis ?? 0) }}</th>
                            <th class="border p-2 text-center">{{ number_format($totalRusak ?? 0) }}</th>
                            <th class="border p-2 text-center">{{ number_format($totalTerjual ?? 0) }}</th>
                            <th class="border p-2 text-center">{{ number_format($totalQty ?? 0) }}</th>
                            <th class="border p-2 text-right">Rp {{ number_format($grandTotal ?? 0, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('laporan.van-sales.export', ['tanggal' => $tanggal]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow transition duration-200 inline-flex items-center gap-2">
                    <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                    Export Excel
                </a>
            </div>
        </div>
    </main>
</div>

<script>
    lucide.createIcons();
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

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}'
    });
</script>
@endif

</body>
</html>