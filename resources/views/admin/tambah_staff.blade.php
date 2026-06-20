<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Staff</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

</head>

<body class="bg-slate-100 font-[Poppins] min-h-screen flex items-center justify-center p-5">

<div class="w-full max-w-3xl bg-white rounded-3xl shadow-2xl p-8">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-slate-800">
            Tambah Staff
        </h1>

        <p class="text-slate-500 mt-2">
            Tambahkan akun staff baru
        </p>

    </div>

    <!-- ERROR -->
    @if ($errors->any())

        <div class="mb-5 bg-red-100 text-red-700 px-5 py-4 rounded-2xl">

            <ul class="list-disc ml-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- FORM -->
    <form action="{{ route('staff.store') }}"
          method="POST"
          class="space-y-5">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>

                <label class="block mb-2 font-medium">
                    Nama
                </label>

                <input type="text"
                       name="nama"
                       class="w-full px-5 py-4 rounded-2xl border border-slate-200">

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    NIK
                </label>

                <input type="text"
                       name="nik"
                       class="w-full px-5 py-4 rounded-2xl border border-slate-200">

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="w-full px-5 py-4 rounded-2xl border border-slate-200">

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    No HP
                </label>

                <input type="text"
                       name="no_hp"
                       class="w-full px-5 py-4 rounded-2xl border border-slate-200">

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Jabatan
                </label>

                <input type="text"
                       name="jabatan"
                       class="w-full px-5 py-4 rounded-2xl border border-slate-200">

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="w-full px-5 py-4 rounded-2xl border border-slate-200">

            </div>

            <div class="md:col-span-2">

                <label class="block mb-2 font-medium">
                    Status
                </label>

                <select name="status"
                        class="w-full px-5 py-4 rounded-2xl border border-slate-200">

                    <option value="Aktif">
                        Aktif
                    </option>

                    <option value="Nonaktif">
                        Nonaktif
                    </option>

                </select>

            </div>

            <div class="md:col-span-2">

                <label class="block mb-2 font-medium">
                    Alamat
                </label>

                <textarea name="alamat"
                          rows="4"
                          class="w-full px-5 py-4 rounded-2xl border border-slate-200"></textarea>

            </div>

        </div>

        <!-- BUTTON -->
        <div class="flex justify-end gap-4 pt-5">

            <a href="{{ route('staff') }}"
               class="px-6 py-4 rounded-2xl bg-slate-200 font-semibold">

                Kembali

            </a>

            <button type="submit"
                    class="px-6 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-semibold shadow-lg">

                Simpan Staff

            </button>

        </div>

    </form>

</div>

</body>
</html>