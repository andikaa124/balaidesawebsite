<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Detail Perangkat Desa</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto bg-white shadow rounded p-6">
        {{-- Foto --}}
        @if($struktur->foto)
            <img src="{{ asset('storage/'.$struktur->foto) }}"
                 alt="{{ $struktur->nama }}"
                 class="w-40 h-40 object-cover rounded-full mx-auto mb-4">
        @else
            {{-- Foto default kalau kosong --}}
            <img src="https://ui-avatars.com/api/?name={{ urlencode($struktur->nama) }}&background=random"
                 alt="{{ $struktur->nama }}"
                 class="w-40 h-40 rounded-full mx-auto mb-4">
        @endif

        {{-- Nama & Jabatan --}}
        <h3 class="text-2xl font-bold text-center">{{ $struktur->nama }}</h3>
        <p class="text-center text-gray-600 mb-4">{{ $struktur->jabatan }}</p>

        {{-- Keterangan --}}
        @if($struktur->keterangan)
            <p class="text-gray-800 leading-relaxed">{{ $struktur->keterangan }}</p>
        @else
            <p class="text-gray-500 italic">Belum ada keterangan.</p>
        @endif

        {{-- Tombol kembali --}}
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                ← Kembali
            </a>
        </div>
    </div>
</x-app-layout>
