<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Balai Desa Rajeg Mulya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7FAF8] text-gray-800 font-sans antialiased">

    <!-- 🌿 Navbar -->
    <nav class="bg-green-800 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo-desa.png') }}" class="w-8 h-8" alt="Logo Desa">
                <span class="font-semibold text-lg">Balai Desa Rajeg Mulya</span>
            </div>
            <div class="space-x-6">
                <a href="/" class="hover:text-green-200 transition">Beranda</a>
                <a href="/struktur" class="hover:text-green-200 transition">Struktur</a>
                <a href="/kontak" class="hover:text-green-200 transition">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- 🌾 Hero Section -->
    <section class="bg-green-50">
        <div class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-green-900 mb-4">
                    Selamat Datang di <span class="text-green-700">Balai Desa Rajeg Mulya</span>
                </h1>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Kami berkomitmen melayani masyarakat dengan sepenuh hati, membangun desa yang maju,
                    sejahtera, dan harmonis.
                </p>
                <div class="flex space-x-4">
                    <a href="/struktur" 
                       class="bg-green-700 text-white px-5 py-3 rounded-lg hover:bg-green-800 transition shadow">
                        Lihat Struktur Desa
                    </a>
                    <a href="/kontak" 
                       class="border border-green-700 text-green-700 px-5 py-3 rounded-lg hover:bg-green-100 transition">
                        Hubungi Kami
                    </a>
                </div>
            </div>
            <div>
                <img src="{{ asset('images/kantor-desa.jpg') }}" alt="Kantor Desa"
                     class="rounded-2xl shadow-lg">
            </div>
        </div>
    </section>

    <!-- 📰 Berita / Informasi -->
    <section class="max-w-6xl mx-auto px-6 py-16">
        <h2 class="text-3xl font-semibold text-green-800 text-center mb-10">Berita dan Informasi</h2>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- 🔸 Berita 1 -->
            <div class="bg-white shadow-md rounded-xl overflow-hidden hover:shadow-lg transition">
                <img src="{{ asset('images/akbargg.png') }}" alt="Gotong Royong"
                     class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-green-700 mb-2">Gotong Royong Bersihkan Lingkungan</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Warga Rajeg Mulya melaksanakan kegiatan gotong royong membersihkan saluran air dan jalan desa.
                    </p>
                    <a href="#" class="text-green-700 font-semibold hover:underline">Baca Selengkapnya →</a>
                </div>
            </div>

            <!-- 🔸 Berita 2 -->
            <div class="bg-white shadow-md rounded-xl overflow-hidden hover:shadow-lg transition">
                <img src="{{ asset('images/marcelgg1.png') }}" alt="Pelatihan UMKM"
                     class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-green-700 mb-2">Pelatihan UMKM untuk Warga Desa</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Balai Desa mengadakan pelatihan kewirausahaan untuk membantu pengembangan UMKM lokal.
                    </p>
                    <a href="#" class="text-green-700 font-semibold hover:underline">Baca Selengkapnya →</a>
                </div>
            </div>

            <!-- 🔸 Berita 3 -->
            <div class="bg-white shadow-md rounded-xl overflow-hidden hover:shadow-lg transition">
                <img src="{{ asset('images/rachulsikma.png') }}" alt="Vaksinasi"
                     class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-green-700 mb-2">Program Vaksinasi Gratis</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Pemerintah Desa bekerja sama dengan Puskesmas Rajeg mengadakan vaksinasi gratis untuk warga.
                    </p>
                    <a href="#" class="text-green-700 font-semibold hover:underline">Baca Selengkapnya →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 🌳 Footer -->
    <footer class="bg-green-900 text-green-100 py-6">
        <div class="max-w-7xl mx-auto text-center">
            <p>&copy; {{ date('Y') }} Pemerintah Desa Rajeg Mulya. Semua hak dilindungi.</p>
        </div>
    </footer>

</body>
</html>
