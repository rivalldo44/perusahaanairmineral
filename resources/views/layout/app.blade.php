<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'SI Distribusi' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON -->
    <script src="https://unpkg.com/lucide@latest"></script>

</head>

<body class="bg-slate-100 font-[Poppins]">

<div class="flex min-h-screen">

    <!-- OVERLAY -->
    <div id="overlay"
         class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden backdrop-blur-sm">
    </div>

    <!-- SIDEBAR -->
    @include('layout.partial.sidebar')

    <!-- MAIN -->
    <main class="flex-1 flex flex-col min-w-0">

        <!-- HEADER -->
        @include('layout.partial.header')

        <!-- CONTENT -->
        <section class="p-5 lg:p-10">

            @yield('content')

        </section>

        <!-- FOOTER -->
        @include('layout.partial.footer')

    </main>

</div>

<script>

    lucide.createIcons();

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    menuBtn?.addEventListener('click', () => {

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

    });

    overlay?.addEventListener('click', () => {

        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');

    });

</script>

</body>
</html>