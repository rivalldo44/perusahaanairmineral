<header class="bg-white/90 backdrop-blur sticky top-0 z-30 border-b border-slate-200">

    <div class="flex items-center justify-between px-5 lg:px-10 py-5">

        <div class="flex items-center gap-4">

            <button id="menuBtn"
                    class="lg:hidden w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center">

                <i data-lucide="menu" class="w-6 h-6"></i>

            </button>

            <div>

                <h1 class="text-2xl lg:text-3xl font-bold text-slate-800">
                    @yield('page-title')
                </h1>

                <p class="text-slate-500 text-sm lg:text-base">
                    @yield('page-subtitle')
                </p>

            </div>

        </div>

        <div class="flex items-center gap-4 lg:gap-6">

            <button class="relative w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center hover:bg-slate-200 transition">

                <i data-lucide="bell" class="w-6 h-6 text-slate-700"></i>

                <span class="absolute top-3 right-3 w-2.5 h-2.5 bg-red-500 rounded-full"></span>

            </button>

            <div class="flex items-center gap-3">

                <div class="hidden sm:block text-right">

                    <h2 class="font-semibold text-slate-800">
                        Administrator
                    </h2>

                    <p class="text-slate-500 text-sm">
                        admin@system.com
                    </p>

                </div>

                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 text-white flex items-center justify-center font-bold text-lg shadow-lg">

                    AD

                </div>

            </div>

        </div>

    </div>

</header>