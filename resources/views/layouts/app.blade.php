<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Balai Desa') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F7FAF8] text-gray-800">
    <!-- 🌿 Navigasi Atas -->
    <nav class="bg-green-800 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo-desa.png') }}" alt="Logo Desa" class="w-8 h-8">
                <span class="text-lg font-semibold tracking-wide">{{ config('app.name', 'Balai Desa RajegMulya') }}</span>
            </div>

            <div class="flex items-center space-x-6">
                <a href="/" class="hover:text-green-200 transition">Beranda</a>
                <a href="/struktur" class="hover:text-green-200 transition">Struktur</a>
                <a href="/kontak" class="hover:text-green-200 transition">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- 🌾 Header Halaman (opsional dari child view) -->
    @isset($header)
        <header class="bg-white shadow-sm border-b border-gray-100">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    <!-- 🏡 Konten Utama -->
    <main>
        @yield('content')
    </main>

    <!-- 🌱 Footer -->
    <footer class="bg-green-900 text-green-100 mt-16">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center">
            <p class="text-sm">
                &copy; {{ date('Y') }} <span class="font-semibold">Pemerintah Desa Rajeg Mulya</span>. 
                Semua hak dilindungi.
            </p>
            <p class="text-green-300 text-xs mt-1">
                Dibangun dengan <span class="text-green-100">Laravel</span> dan <span class="text-green-100">Tailwind CSS</span>.
            </p>
        </div>
    </footer>

    <!-- 🌤️ Scroll to top (opsional) -->
    <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-6 right-6 bg-green-700 hover:bg-green-800 text-white p-3 rounded-full shadow-lg transition-all duration-300">
        ↑
    </button>
</body>
</html>
