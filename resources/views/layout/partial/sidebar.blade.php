<aside id="sidebar"
       class="fixed lg:static top-0 left-0 z-50 w-72 min-h-screen bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-all duration-300 shadow-2xl overflow-y-auto">

    <div>

        <!-- BRAND -->
        <div class="px-8 py-10 border-b border-blue-700/40">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-white/10 flex items-center justify-center backdrop-blur">

                    <i data-lucide="droplets"
                       class="w-8 h-8 text-cyan-300"></i>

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

            <!-- DASHBOARD (sudah disamakan dengan menu lain) -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                <i data-lucide="layout-dashboard"></i>

                Dashboard

            </a>
            <a href="{{ route('stok') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                <i data-lucide="warehouse"></i>

                Stok Gudang

            </a>
            <a href="{{ route('barang.masuk.pabrik') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                <i data-lucide="factory"></i>

                Barang masuk Dari Pabrik

            </a>

            <a href="{{ route('barang.masuk.vansales') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                <i data-lucide="rotate-ccw"></i>

                pengembalian distribusi vansales

            </a>

            <!-- BARANG KELUAR -->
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

    <!-- BOTTOM SECTION -->
    <div>
        <!-- FOOTER SIDEBAR -->
        <div class="px-6 pb-6">

            <div class="bg-white/5 border border-white/10 rounded-2xl p-4 text-center backdrop-blur-sm">

                <p class="text-blue-100 text-sm font-semibold">
                    SI Distribusi Air Mineral
                </p>

                <p class="text-blue-300 text-xs mt-1">
                    Sistem Informasi Distribusi & Gudang
                </p>

                <div class="h-px bg-white/10 my-3"></div>

                <p class="text-blue-400 text-xs">
                    © {{ date('Y') }} All Rights Reserved
                </p>

            </div>

        </div>

    </div>

</aside>