{{-- Layout utama dashboard. Semua halaman setelah login pakai layout ini lewat <x-app-layout>. --}}
{{-- Mau nambah menu? Tambah satu <a> di sidebar bawah, ikuti pola yang sudah ada. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex">
            {{-- Sidebar kiri. Di HP disembunyikan (hidden md:flex), navigasi atas Breeze tetap jalan. --}}
            <aside class="w-56 bg-gray-900 text-white flex-shrink-0 hidden md:flex md:flex-col">
                <div class="px-4 py-5 text-lg font-bold">
                    {{ config('app.name', 'Laravel') }}
                </div>
                <nav class="flex-1 px-2 space-y-1">
                    {{-- Menu aktif dikasih warna beda lewat routeIs, biar user tahu dia lagi di halaman apa. --}}
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('pelanggan.index') }}" class="block px-3 py-2 rounded {{ request()->routeIs('pelanggan.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                        Pelanggan
                    </a>
                    {{-- Tambah menu baru di sini. Satu menu satu baris, jangan bikin komponen dulu. --}}
                </nav>
                <div class="px-4 py-4 text-xs text-gray-400">
                    {{ Auth::user()->name }}
                </div>
            </aside>

            <div class="flex-1 min-w-0">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
