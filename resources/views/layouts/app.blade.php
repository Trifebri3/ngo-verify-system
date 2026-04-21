<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Yota Adiwidya Center — Digital Ecosystem</title>

        <link rel="icon" type="image/png" href="https://siyota.org/image/logo.png">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased text-slate-900 bg-[#FBFBFC]"> {{-- Warna bg lebih luxury --}}

        <div class="min-h-screen flex flex-col relative">

            {{-- Floating Navigation --}}
            <nav class="sticky top-0 z-50 glass border-b border-slate-200/50">
                @include('layouts.navigation')
            </nav>

            {{-- Header Section dengan sentuhan minimalis --}}
            @isset($header)
                <header class="relative overflow-hidden pt-12 pb-8 bg-white">
                    {{-- Aksen Hijau Lemon Halus --}}
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-lime-100/50 rounded-full blur-3xl"></div>

                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                        <div class="flex items-center gap-6">
                            <div class="p-3 bg-white shadow-xl shadow-slate-200/50 rounded-2xl border border-slate-100">
                                <img src="https://siyota.org/image/logo.png" alt="Logo Yota" class="h-12 w-auto">
                            </div>
                            <div>
                                <h1 class="text-xs font-bold text-lime-500 uppercase tracking-[0.3em] mb-1">
                                    Yota Management System
                                </h1>
                                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">
                                    {{ $header }}
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
            @endisset

            {{-- Main Content Area --}}
            <main class="flex-grow">
                <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
                    <div class="animate-in fade-in slide-in-from-bottom-4 duration-700">
                        {{ $slot }}
                    </div>
                </div>
            </main>

            {{-- Footer High-End --}}
            <footer class="bg-slate-900 pt-16 pb-8 text-white mt-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col items-center">
                        <img src="https://siyota.org/image/logo.png" alt="Logo Yota" class="h-12 w-auto mb-6 brightness-0 invert opacity-90">
                        <h2 class="text-lg font-semibold tracking-widest uppercase mb-2">Yota Adiwidya Center</h2>
                        <p class="text-slate-400 text-sm max-w-md text-center font-light leading-relaxed">
                            Membangun integritas digital melalui sistem verifikasi aman untuk keberlanjutan masa depan Nusantara.
                        </p>

                        <div class="flex gap-6 mt-10 mb-10">
                            <div class="h-[1px] w-12 bg-slate-700 my-auto"></div>
                            <div class="flex gap-4">
                                <span class="w-2 h-2 rounded-full bg-lime-400 animate-pulse"></span>
                                <span class="text-xs uppercase tracking-widest text-slate-500">System Secure Verified</span>
                            </div>
                            <div class="h-[1px] w-12 bg-slate-700 my-auto"></div>
                        </div>

                        <div class="text-slate-500 text-[10px] uppercase tracking-widest">
                            &copy; {{ date('Y') }} Yayasan Yota Wujudkan Asa. Crafted for Excellence.
                        </div>
                    </div>
                </div>
            </footer>
        </div>

    </body>
</html>
