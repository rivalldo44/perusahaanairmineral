<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mindy Bio Mineral</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-100 via-gray-200 to-slate-300 flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-6xl bg-white shadow-2xl rounded-3xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">

        <!-- LEFT SIDE -->
        <div class="hidden lg:flex flex-col justify-center items-center bg-gradient-to-br from-blue-900 to-sky-600 text-white p-16 relative overflow-hidden">

            <!-- Decorative Circle -->
            <div class="absolute w-72 h-72 bg-white/10 rounded-full -top-20 -left-20"></div>
            <div class="absolute w-96 h-96 bg-white/10 rounded-full -bottom-32 -right-32"></div>

            <!-- Logo -->
            <img
                src="{{ asset('image/logo.png') }}"
                alt="Mindy Bio Mineral"
                class="w-64 mb-8 relative z-10 drop-shadow-2xl"
            >

            <!-- Brand -->
            <h1 class="text-5xl font-extrabold mb-4 relative z-10 text-center leading-tight">
                Mindy Bio Mineral
            </h1>

            <p class="text-xl text-blue-100 text-center max-w-md relative z-10 leading-relaxed">
                Sistem Informasi Manajemen Distribusi dan Stok Produk Air Mineral.
            </p>

        </div>

        <!-- RIGHT SIDE -->
        <div class="p-8 sm:p-12 lg:p-16 flex items-center justify-center bg-white">

            <div class="w-full max-w-md">

                <!-- MOBILE LOGO -->
                <div class="lg:hidden flex justify-center mb-6">

                    <img
                        src="{{ asset('image/logo.png') }}"
                        alt="Logo"
                        class="w-40"
                    >

                </div>

                <!-- TITLE -->
                <div class="mb-10 text-center lg:text-left">

                    <h2 class="text-4xl font-bold text-gray-800 mb-3">
                        Welcome Back
                    </h2>

                    <p class="text-gray-500 text-lg">
                        Sign in to continue your dashboard access.
                    </p>

                </div>

                <!-- ERROR MESSAGE -->
                @if(session('error'))

                    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl">

                        {{ session('error') }}

                    </div>

                @endif

                <!-- FORM -->
                <form method="POST" action="{{ route('login.process') }}">

                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-6">

                        <label class="block text-gray-700 font-semibold mb-2">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                            class="w-full px-5 py-4 rounded-xl border border-gray-300 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        >

                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-6">

                        <label class="block text-gray-700 font-semibold mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                            class="w-full px-5 py-4 rounded-xl border border-gray-300 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        >

                    </div>

                    <!-- REMEMBER -->
                    <div class="flex items-center justify-between mb-8">

                        <label class="flex items-center gap-3 text-gray-600">

                            <input
                                type="checkbox"
                                name="remember"
                                class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                            >

                            Remember me

                        </label>

                        <a href="#"
                           class="text-blue-600 hover:text-blue-800 font-medium transition">

                            Forgot Password?

                        </a>

                    </div>

                    <!-- BUTTON -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-blue-900 to-sky-600 text-white py-4 rounded-xl text-lg font-bold hover:scale-[1.02] hover:shadow-xl transition duration-300"
                    >

                        Sign In

                    </button>

                </form>

                <!-- FOOTER -->
                <div class="mt-10 text-center text-gray-500">

                    Don’t have an account?

                    <a href="/register"
                       class="text-blue-700 font-semibold hover:underline">

                        Create Account

                    </a>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
```
