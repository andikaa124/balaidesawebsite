@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Struktur Organisasi Desa</h1>
            <p class="text-gray-500">Struktur kepengurusan dan perangkat desa</p>
        </div>

        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($struktur as $item)
                <div class="bg-white border border-gray-100 rounded-2xl shadow-md hover:shadow-xl transition duration-300 ease-in-out transform hover:-translate-y-1">
                    <div class="flex flex-col items-center text-center p-8">
                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" 
                                 alt="{{ $item->nama }}"
                                 class="w-28 h-28 object-cover rounded-full shadow-sm border-2 border-gray-200 mb-5">
                        @else
                            <div class="w-28 h-28 bg-gray-100 flex items-center justify-center rounded-full text-gray-400 text-sm mb-5 shadow-inner">
                                Tidak ada foto
                            </div>
                        @endif

                        <h2 class="text-lg font-semibold text-gray-800">{{ $item->nama }}</h2>
                        <p class="text-sm text-gray-500 mb-4">{{ $item->jabatan }}</p>

                        <a href="{{ route('struktur.show', $item->id) }}" 
                           class="inline-block bg-green-600 text-white text-sm font-medium px-5 py-2 rounded-full hover:bg-green-700 transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <p class="col-span-3 text-center text-gray-500">Belum ada data struktur organisasi.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
