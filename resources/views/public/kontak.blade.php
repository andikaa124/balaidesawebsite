@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold text-green-800 mb-6 text-center">Kontak Balai Desa Rajeg Mulya</h1>

    <div class="grid md:grid-cols-2 gap-8">
        <div>
            <h2 class="text-xl font-semibold text-green-700 mb-3">Informasi Kontak</h2>
            <p class="text-gray-700 mb-2"><strong>Alamat:</strong> Desa Rajeg Mulya, Kec. Rajeg, Kab. Tangerang, Banten</p>
            <p class="text-gray-700 mb-2"><strong>Telepon:</strong> (021) 555-1234</p>
            <p class="text-gray-700 mb-2"><strong>Email:</strong> rajegmulya@example.com</p>
            <p class="text-gray-700"><strong>Jam Operasional:</strong> Senin ‒ Jumat, 08.00 ‒ 16.00 WIB</p>

            <div class="mt-6">
                <a href="https://wa.me/6281234567890" 
                   class="inline-block bg-green-700 text-white px-5 py-3 rounded-lg hover:bg-green-800 transition">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>

        <div>
            <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.461317229932!2d106.521119!3d-6.122012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f6f2c2b6f10f%3A0x7e3c8ad147b1fcd9!2sDesa%20Rajeg%20Mulya%2C%20Kec.%20Rajeg%2C%20Kabupaten%20Tangerang%2C%20Banten!5e0!3m2!1sid!2sid!4v1739573957890!5m2!1sid!2sid" 
    width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
</iframe>

        </div>
    </div>
</div>
@endsection
