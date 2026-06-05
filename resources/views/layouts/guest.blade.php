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
                            }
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
                }
                input, select, textarea, button {
                    transition: all 180ms ease;
                }
            </style>
        @endif
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-slate-100 px-4 py-10 text-slate-900">
            <div class="mx-auto flex min-h-[calc(100vh-5rem)] w-full max-w-6xl items-center justify-center">
                <div class="grid w-full overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm xl:grid-cols-[1.1fr_0.9fr]">
                    <div class="hidden flex-col justify-between bg-blue-600 p-10 text-white xl:flex">
                        <div>
                            <a href="/" class="inline-flex items-center gap-3 text-lg font-semibold text-white">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-blue-600 shadow-sm">
                                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5.75 5.75A2.75 2.75 0 0 1 8.5 3h8.25A2.25 2.25 0 0 1 19 5.25v12.5A2.25 2.25 0 0 1 16.75 20H8.5a2.75 2.75 0 0 0-2.75 2.75V5.75Z" fill="currentColor" opacity=".16"/>
                                        <path d="M8.5 4h8.25C17.44 4 18 4.56 18 5.25v13.5H8.5a2.75 2.75 0 0 0-2.5 1.61V5.75A1.75 1.75 0 0 1 8.5 4Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                        <path d="M8.5 7.5H15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        <path d="M8.5 10.5H15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        <path d="M8.5 18.75H18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        <path d="M6 19.25c.61-.5 1.41-.75 2.5-.75H18v1H8.5c-1.37 0-2.5 1.13-2.5 2.5v-2.75Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                PustakaKu
                            </a>
                            <div class="mt-10 max-w-md">
                                <p class="text-sm uppercase tracking-[0.35em] text-blue-100">Digital Reading Hub</p>
                                <h1 class="mt-4 font-['Plus_Jakarta_Sans'] text-4xl font-bold leading-tight text-white">
                                    Platform perpustakaan digital yang sederhana dan mudah digunakan.
                                </h1>
                                <p class="mt-5 text-sm leading-7 text-blue-50">
                                    Login untuk membaca buku, menyimpan bookmark, melihat riwayat baca, dan mengelola koleksi jika Anda admin.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm text-blue-50">
                            <div class="rounded-2xl border border-white/20 bg-white/10 p-4">
                                <p class="text-2xl font-bold text-white">PDF Viewer</p>
                                <p class="mt-2">Baca online langsung dari browser.</p>
                            </div>
                            <div class="rounded-2xl border border-white/20 bg-white/10 p-4">
                                <p class="text-2xl font-bold text-white">Role Based</p>
                                <p class="mt-2">Panel admin dan dashboard user terpisah jelas.</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-full bg-white p-6 text-slate-900 sm:p-8 lg:p-10">
                        <div class="mb-8 xl:hidden">
                            <a href="/" class="inline-flex items-center gap-3 text-lg font-semibold text-slate-900">
                                <x-book-logo class="h-10 w-10" />
                                PustakaKu
                            </a>
                        </div>

                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
