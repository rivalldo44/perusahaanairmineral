<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <title>Register - Mindy Bio Mineral</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-100 via-sky-100 to-blue-200 flex items-center justify-center p-4">

    <!-- Background Blur -->
    <div class="absolute top-0 left-0 w-72 h-72 bg-blue-400/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-300/30 rounded-full blur-3xl"></div>

    <div class="relative w-full max-w-6xl bg-white/80 backdrop-blur-xl shadow-2xl rounded-3xl overflow-hidden grid grid-cols-1 lg:grid-cols-2 border border-white/40">

        <!-- LEFT SIDE -->
        <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-blue-900 via-sky-700 to-cyan-500 p-14 text-white relative overflow-hidden">

            <!-- Decorative -->
            <div class="absolute -top-16 -left-16 w-64 h-64 bg-white/10 rounded-full"></div>
            <div class="absolute bottom-0 right-0 w-72 h-72 bg-white/10 rounded-full"></div>

            <div class="relative z-10">

                <img src="{{ asset('images/logo.png') }}"
                     alt="Logo"
                     class="w-40 mb-8 drop-shadow-xl">

                <h1 class="text-5xl font-black leading-tight mb-6">
                    Mindy Bio Mineral
                </h1>

                <p class="text-lg text-blue-100 leading-relaxed">
                    Sistem Informasi Manajemen Distribusi dan
                    Stok Produk Air Mineral berbasis web modern.
                </p>

            </div>

            <div class="relative z-10">
                <p class="text-sm text-blue-100">
                    © 2026 Mindy Bio Mineral
                </p>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="p-8 sm:p-12 lg:p-16 flex items-center">

            <div class="w-full">

                <div class="mb-10">

                    <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center mb-6 shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-8 h-8 text-blue-700"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M18 9v3m0 0v3m0-3h3m-3 0h-3M8 7a4 4 0 110 8 4 4 0 010-8zm0 0V5m0 10v2m-4-6H2m12 0h2"/>
                        </svg>
                    </div>

                    <h2 class="text-4xl font-extrabold text-slate-800 mb-3">
                        Create Account
                    </h2>

                    <p class="text-slate-500 text-lg">
                        Register to access your dashboard.
                    </p>
                </div>

                <!-- ERROR -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl">
                        <ul class="list-disc ml-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM -->
                <form action="/register" method="POST" class="space-y-6">

                    @csrf

                    <!-- NAME -->
                    <div>
                        <label class="block mb-2 font-semibold text-slate-700">
                            Full Name
                        </label>

                        <input type="text"
                               name="name"
                               placeholder="Enter your full name"
                               class="w-full rounded-2xl border border-slate-300 bg-white/70 px-5 py-4 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition duration-300 shadow-sm">
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="block mb-2 font-semibold text-slate-700">
                            Email Address
                        </label>

                        <input type="email"
                               name="email"
                               placeholder="Enter your email"
                               class="w-full rounded-2xl border border-slate-300 bg-white/70 px-5 py-4 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition duration-300 shadow-sm">
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="block mb-2 font-semibold text-slate-700">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               placeholder="Create password"
                               class="w-full rounded-2xl border border-slate-300 bg-white/70 px-5 py-4 focus:outline-none focus:ring-4 focus:ring-blue-200 focus:border-blue-500 transition duration-300 shadow-sm">
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-700 to-cyan-500 hover:scale-[1.02] hover:shadow-2xl transition-all duration-300 text-white font-bold py-4 rounded-2xl shadow-lg">

                        Create Account
                    </button>

                </form>

                <!-- LOGIN -->
                <div class="mt-8 text-center text-slate-600">

                    Already have an account?

                    <a href="/login"
                       class="text-blue-700 font-bold hover:underline">
                        Login
                    </a>

                </div>

            </div>

        </div>

    </div>

</body>
</html>