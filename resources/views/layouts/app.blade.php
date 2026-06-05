<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PustakaKu') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600;plus-jakarta-sans:600,700&display=swap" rel="stylesheet" />

        @php($hasViteAssets = file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))

        <!-- Scripts -->
        @if ($hasViteAssets)
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
            <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
            <script>
                tailwind.config = {
                    theme: {
                        extend: {
                            fontFamily: {
                                sans: ['Instrument Sans', 'sans-serif'],
                                display: ['Plus Jakarta Sans', 'sans-serif'],
                            },
                        }
                    }
                };
            </script>
            <style>
                html {
                    scroll-behavior: smooth;
                }
                body {
                    background: #f8fafc;
                    color: #0f172a;
                }
                .line-clamp-3,
                .line-clamp-4 {
                    display: -webkit-box;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }
                .line-clamp-3 {
                    -webkit-line-clamp: 3;
                }
                .line-clamp-4 {
                    -webkit-line-clamp: 4;
                }
                ::-webkit-scrollbar {
                    width: 10px;
                    height: 10px;
                }
                ::-webkit-scrollbar-thumb {
                    background: rgba(103, 232, 249, 0.25);
                    border-radius: 9999px;
                }
                ::-webkit-scrollbar-track {
                    background: rgba(15, 23, 42, 0.6);
                }
                .pagination nav > div:first-child {
                    display: none;
                }
                .pagination span[aria-current="page"] > span,
                .pagination a,
                .pagination span[aria-disabled="true"] > span {
                    border-radius: 9999px;
                    border: 1px solid #cbd5e1;
                    background: #ffffff;
                    color: #334155;
                    box-shadow: none;
                }
                .pagination span[aria-current="page"] > span {
                    background: #2563eb;
                    color: #ffffff;
                    border-color: #2563eb;
                }
                .pagination a:hover {
                    background: #eff6ff;
                    color: #1d4ed8;
                }
            </style>
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="min-h-screen bg-slate-50">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-slate-200 bg-white">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <div class="mb-6">
                    <x-flash-message />
                </div>
                {{ $slot }}
            </main>

            <footer class="mt-12 border-t border-slate-200 bg-white">
                <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-4 lg:px-8">
                    <div>
                        <div class="flex items-center gap-3">
                            <x-book-logo class="h-10 w-10" />
                            <span class="font-['Plus_Jakarta_Sans'] text-lg font-semibold text-slate-900">PustakaKu</span>
                        </div>
                        <p class="mt-4 text-sm leading-7 text-slate-500">
                            Platform perpustakaan digital untuk membaca buku online, menemukan referensi baru, dan menikmati koleksi bacaan dengan tampilan yang nyaman.
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Navigasi</h3>
                        <div class="mt-4 space-y-3 text-sm">
                            <a href="{{ route('home') }}" class="block text-slate-600 hover:text-blue-600">Beranda</a>
                            <a href="{{ route('books.index') }}" class="block text-slate-600 hover:text-blue-600">Katalog</a>
                            @auth
                                <a href="{{ route('dashboard') }}" class="block text-slate-600 hover:text-blue-600">Dashboard</a>
                            @endauth
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Kontak</h3>
                        <div class="mt-4 space-y-3 text-sm text-slate-600">
                            <p>Katalog: +62 812 1671 7725</p>
                            <p>Dashboard: Surabaya, Jawa Timur, Indonesia</p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
