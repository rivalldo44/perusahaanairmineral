<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mindy Bio Mineral</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Background utama dengan gambar mata.png */
        .login-bg {
            background-image: url('{{ asset('image/mata.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }
        .login-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }
        .login-card {
            position: relative;
            z-index: 2;
        }

        /* Background form kanan: biru kalem (soft blue) */
        .form-bg {
            background: linear-gradient(135deg, #a0c4ff, #cfe3ff);
        }

        /* Gaya input seperti bubble air */
        .bubble-input {
            background: linear-gradient(145deg, #e0f0ff, #b8d8ff);
            border: none;
            border-radius: 50px;
            padding: 1rem 1.5rem;
            width: 100%;
            font-size: 1rem;
            font-weight: 500;
            color: #035d8c;
            box-shadow: inset 2px 2px 5px rgba(0,0,0,0.05), 0 4px 12px rgba(0,80,140,0.15);
            transition: all 0.3s ease;
        }
        .bubble-input:focus {
            outline: none;
            background: linear-gradient(145deg, #cae6ff, #a2ceff);
            box-shadow: inset 0 0 5px rgba(0,0,0,0.05), 0 6px 16px rgba(0,100,180,0.25);
            transform: scale(1.01);
        }
        .bubble-input::placeholder {
            color: #2c7eb6;
            font-weight: 400;
            opacity: 0.8;
        }

        /* Efek bubble kecil */
        .bubble-container {
            position: relative;
            overflow: hidden;
        }
        .bubble {
            position: absolute;
            background: rgba(255,255,255,0.4);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes float {
            0% { transform: translateY(0) scale(1); opacity: 0.5; }
            100% { transform: translateY(-40px) scale(1.3); opacity: 0; }
        }
        .bubble-float {
            animation: float 5s infinite ease-in-out;
        }

        /* ===== PERBAIKAN LANJUTAN UNTUK LOGO ===== */
        /* Metode 1: Masking untuk menghilangkan background putih/terang */
        .logo-transparent {
            background: transparent !important;
            /* Mask: area putih jadi transparan, area gelap tetap */
            mask-image: linear-gradient(white, white);
            -webkit-mask-image: linear-gradient(white, white);
            /* Jika logo punya background putih solid, ini akan membuatnya transparan */
            mask-composite: exclude;
            -webkit-mask-composite: xor;
        }

        /* Metode 2: Tambahkan background warna yang sama dengan form (fallback) */
        .logo-wrapper {
            background-color: transparent;
            display: inline-block;
            mix-blend-mode: multiply; /* Tetap pakai multiply untuk bantu */
        }

        /* Untuk kasus ekstrim, gunakan filter untuk kontras */
        .logo-transparent-hard {
            filter: brightness(1.05) contrast(1.1);
            mix-blend-mode: hard-light;
        }

        /* Anda bisa coba salah satu class di atas, atau gabungkan */
        .logo-final {
            background: transparent;
            mix-blend-mode: multiply;
            filter: drop-shadow(0 0 0 rgba(0,0,0,0)); /* hapus bayangan */
        }
    </style>
</head>

<body class="min-h-screen login-bg flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-6xl login-card shadow-2xl rounded-3xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">

        <!-- LEFT SIDE (Branding) -->
        <div class="hidden lg:flex flex-col justify-center items-center bg-gradient-to-br from-blue-900/70 to-sky-600/70 text-white p-16 relative overflow-hidden backdrop-blur-sm">
            <div class="absolute w-72 h-72 bg-white/20 rounded-full -top-20 -left-20"></div>
            <div class="absolute w-96 h-96 bg-white/20 rounded-full -bottom-32 -right-32"></div>
            <!-- LOGO dengan perbaikan maksimal -->
            <div class="logo-wrapper">
                <img src="{{ asset('image/logo1.png') }}" alt="Mindy Bio Mineral" 
                     class="w-64 mb-8 relative z-10 drop-shadow-2xl logo-final">
            </div>
            <h1 class="text-5xl font-extrabold mb-4 relative z-10 text-center leading-tight">Mindy Bio Mineral</h1>
            <p class="text-xl text-blue-100 text-center max-w-md relative z-10 leading-relaxed">
                Sistem Informasi Manajemen Distribusi dan Stok Produk Air Mineral.
            </p>
        </div>

        <!-- RIGHT SIDE (Form Login) -->
        <div class="p-8 sm:p-12 lg:p-16 flex items-center justify-center form-bg relative bubble-container">

            <!-- Gelembung hiasan -->
            <div class="bubble w-12 h-12 top-10 left-5 bubble-float" style="animation-delay: 0s;"></div>
            <div class="bubble w-8 h-8 bottom-20 right-8 bubble-float" style="animation-delay: 1.5s;"></div>
            <div class="bubble w-16 h-16 top-1/3 right-0 bubble-float" style="animation-delay: 2.5s;"></div>
            <div class="bubble w-6 h-6 bottom-32 left-10 bubble-float" style="animation-delay: 0.8s;"></div>
            <div class="bubble w-10 h-10 top-2/3 left-8 bubble-float" style="animation-delay: 3.2s;"></div>

            <div class="w-full max-w-md relative z-10">

                <!-- MOBILE LOGO -->
                <div class="lg:hidden flex justify-center mb-6">
                    <div class="logo-wrapper">
                        <img src="{{ asset('image/logo1.png') }}" alt="Logo" class="w-40 logo-final">
                    </div>
                </div>

                <div class="mb-10 text-center lg:text-left">
                    <h2 class="text-4xl font-bold text-blue-900 mb-3">Welcome Back</h2>
                    <p class="text-blue-800 text-lg">Login menggunakan NIK Karyawan dan Password.</p>
                </div>

                @if(session('error'))
                    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-blue-900 font-bold mb-2">NIK Karyawan</label>
                        <input type="text" name="nik" placeholder="Masukkan NIK" value="{{ old('nik') }}" required
                               class="bubble-input">
                    </div>

                    <div class="mb-6">
                        <label class="block text-blue-900 font-bold mb-2">Password</label>
                        <input type="password" name="password" placeholder="Masukkan password" required
                               class="bubble-input">
                    </div>

                    <div class="flex items-center justify-between mb-8">
                        <label class="flex items-center gap-3 text-blue-800">
                            <input type="checkbox" name="remember" class="w-5 h-5 rounded border-blue-400 text-blue-600 focus:ring-blue-500">
                            Remember me
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-800 to-sky-500 text-white py-4 rounded-full text-lg font-bold hover:scale-[1.02] hover:shadow-xl transition duration-300 shadow-lg">
                        Login Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.bubble-input').forEach(input => {
            input.addEventListener('focus', () => {
                let bubbles = document.querySelectorAll('.bubble');
                bubbles.forEach(b => {
                    b.style.transform = 'scale(1.15)';
                    setTimeout(() => { b.style.transform = 'scale(1)'; }, 300);
                });
            });
        });
    </script>
</body>
</html>