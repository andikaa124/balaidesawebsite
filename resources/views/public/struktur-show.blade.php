@extends('layouts.app')

@section('content')
<div class="bg-[#F7FAF8] min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-green-800 mb-2">Detail Struktur Organisasi</h1>
            <p class="text-gray-500">Informasi detail perangkat desa</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-3xl shadow-md p-10 mx-auto text-center max-w-lg hover:shadow-lg transition-all duration-300">
            @if($item->foto)
                <img src="{{ asset('storage/' . $item->foto) }}" 
                     alt="{{ $item->nama }}" 
                     class="w-40 h-40 object-cover mx-auto rounded-full border-4 border-green-200 mb-6 shadow">
            @else
                <div class="w-40 h-40 bg-gray-100 flex items-center justify-center mx-auto rounded-full text-gray-400 mb-6 shadow-inner">
                    Tidak ada foto
                </div>
            @endif

            <h2 class="text-xl font-semibold text-gray-900">{{ $item->nama }}</h2>
            <p class="text-green-700 text-sm font-medium mb-2">{{ $item->jabatan }}</p>

            <div class="w-20 mx-auto my-4 border-b-2 border-green-600"></div>

            <p class="text-gray-500 text-sm leading-relaxed">
                Anggota aktif dalam struktur pemerintahan desa yang memiliki tanggung jawab sesuai jabatan masing-masing.
            </p>

            <a href="{{ url('/struktur') }}" 
               class="inline-block mt-6 text-green-700 hover:text-green-900 font-semibold text-sm transition">
                ← Kembali ke Struktur Organisasi
            </a>
        </div>
    </div>
</div>
@endsection
