<header class="bg-white/90 backdrop-blur sticky top-0 z-30 border-b border-slate-200">

    <div class="flex items-center justify-between px-5 lg:px-10 py-5">

        <!-- LEFT -->
        <div class="flex items-center gap-4">

            <!-- MENU MOBILE -->
            <button id="menuBtn"
                    class="lg:hidden w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center">

                <i data-lucide="menu"
                   class="w-6 h-6">
                </i>

            </button>

            <!-- TITLE -->
            <div>

                <h1 class="text-2xl lg:text-3xl font-bold text-slate-800">

                    @yield('page-title')

                </h1>

                <p class="text-slate-500 text-sm lg:text-base">

                    @yield('page-subtitle')

                </p>

            </div>

        </div>

        <!-- RIGHT -->
        <div class="flex items-center gap-4 lg:gap-6">

            <!-- PROFILE DROPDOWN -->
            <div class="relative">

                <!-- BUTTON -->
                <button id="profileBtn"
                        class="flex items-center gap-3 hover:bg-slate-100 px-3 py-2 rounded-2xl transition duration-300">

                    <!-- USER INFO -->
                    <div class="hidden sm:block text-right">

                        <h2 class="font-semibold text-slate-800">

                            {{ Auth::user()->nama }}

                        </h2>

                        <p class="text-slate-500 text-sm">

                            {{ Auth::user()->jabatan }}

                        </p>

                    </div>

                    <!-- AVATAR -->
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 text-white flex items-center justify-center font-bold text-lg shadow-lg">

                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}

                    </div>

                    <!-- ARROW -->
                    <i data-lucide="chevron-down"
                       class="w-5 h-5 text-slate-500">
                    </i>

                </button>

                <!-- DROPDOWN -->
                <div id="profileDropdown"
                     class="hidden absolute right-0 mt-4 w-72 bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-50">

                    <!-- TOP -->
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">

                        <div class="flex items-center gap-4">

                            <!-- AVATAR -->
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 text-white flex items-center justify-center font-bold text-xl shadow-lg">

                                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}

                            </div>

                            <!-- INFO -->
                            <div>

                                <h3 class="font-bold text-slate-800 text-lg">

                                    {{ Auth::user()->nama }}

                                </h3>

                                <p class="text-slate-500 text-sm">

                                    {{ Auth::user()->email }}

                                </p>

                                <span class="inline-block mt-2 bg-blue-100 text-blue-600 text-xs px-3 py-1 rounded-full font-medium">

                                    {{ Auth::user()->role }}

                                </span>

                            </div>

                        </div>

                    </div>

                    <!-- MENU -->
                    <div class="p-3">

                        <!-- LOGOUT -->
                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button type="submit"
                                    class="w-full flex items-center gap-3 px-4 py-4 rounded-2xl text-red-600 hover:bg-red-50 transition duration-300 font-semibold">

                                <i data-lucide="log-out"
                                   class="w-5 h-5">
                                </i>

                                Logout

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</header>

<!-- PROFILE DROPDOWN SCRIPT -->
<script>

    const profileBtn = document.getElementById('profileBtn');

    const profileDropdown = document.getElementById('profileDropdown');

    profileBtn.addEventListener('click', function (e) {

        e.stopPropagation();

        profileDropdown.classList.toggle('hidden');

    });

    window.addEventListener('click', function (e) {

        if (
            !profileBtn.contains(e.target) &&
            !profileDropdown.contains(e.target)
        ) {

            profileDropdown.classList.add('hidden');

        }

    });

</script>