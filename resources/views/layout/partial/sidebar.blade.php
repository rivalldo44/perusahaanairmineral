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

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-4 bg-gradient-to-r from-blue-500 to-cyan-400 px-5 py-4 rounded-2xl text-lg font-semibold shadow-lg shadow-blue-500/20">

                <i data-lucide="layout-dashboard"></i>

                Dashboard

            </a>

            <p class="text-blue-300 text-sm px-2 pt-5 pb-2 uppercase tracking-widest">
                Master Data
            </p>

            <a href="{{ route('vansales') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                <i data-lucide="truck"></i>

                Van Sales

            </a>

            <a href="#"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                <i data-lucide="warehouse"></i>

                Stok Gudang

            </a>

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

            <p class="text-blue-300 text-sm px-2 pt-5 pb-2 uppercase tracking-widest">
                Barang Keluar
            </p>

            <a href="{{ route('barang.keluar.distribusi') }}"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl text-lg font-medium hover:bg-white/10 transition duration-300">

                <i data-lucide="send"></i>

                Distribusi Van Sales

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