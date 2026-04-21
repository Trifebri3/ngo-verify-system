<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login | Yota Adiwidya Center</title>

        <link rel="icon" type="image/png" href="https://siyota.org/image/logo.png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        {{-- Background Putih Bersih dengan gradasi lembut ke Hijau Lemon di pojok --}}
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-white bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-lime-50 via-white to-white">

            <div class="transition-transform duration-500 hover:scale-105">
                <a href="/" class="flex flex-col items-center">
                    {{-- Logo Utama --}}
                    <img src="https://siyota.org/image/logo.png" alt="Logo Yota" class="w-24 h-auto drop-shadow-sm">
                    <h1 class="mt-4 text-sm font-bold tracking-[0.2em] uppercase text-gray-400">Yota Adiwidya Center</h1>
                </a>
            </div>

            {{-- Card dengan aksen border tipis Hijau Lemon di bagian atas --}}
            <div class="w-full sm:max-w-md mt-8 px-8 py-10 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.05)] border-t-4 border-lime-400 overflow-hidden sm:rounded-2xl">
                <div class="mb-6 text-center">
                    <h2 class="text-xl font-semibold text-gray-800">Selamat Datang</h2>
                    <p class="text-sm text-gray-400 mt-1">Sistem Verifikasi & Administrasi Digital</p>
                </div>

                {{ $slot }}
            </div>

            {{-- Footer Guest --}}
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-400 tracking-widest uppercase">
                    &copy; {{ date('Y') }} Yayasan Yota Wujudkan Asa
                </p>
            </div>
        </div>
    </body>
</html>
