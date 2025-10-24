@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <a href="{{ route('struktur.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">
        ← Kembali ke Struktur Organisasi
    </a>

    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h1 class="text-2xl font-bold mb-2">{{ $item->nama }}</h1>
        <p class="text-gray-700 mb-4">{{ $item->jabatan }}</p>

        @if($item->foto)
            <img src="{{ asset('storage/' . $item->foto) }}" 
                 alt="{{ $item->nama }}" 
                 class="mx-auto w-48 h-48 object-cover rounded-full shadow mb-4">
        @else
            <div class="w-48 h-48 bg-gray-200 mx-auto rounded-full flex items-center justify-center text-gray-500 mb-4">
                Tidak ada foto
            </div>
        @endif

        @if($item->keterangan)
            <p class="text-gray-600 leading-relaxed">{{ $item->keterangan }}</p>
        @else
            <p class="text-gray-400 italic">Belum ada keterangan.</p>
        @endif
    </div>
</div>
@endsection
