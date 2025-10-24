@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Penduduk -->
        <div class="bg-white rounded-lg p-6 shadow text-center">
            <p class="text-sm text-gray-500">Total Penduduk</p>
            <p class="text-2xl font-bold text-gray-800">{{ $total_penduduk }} Jiwa</p>
        </div>

        <!-- Total Keluarga -->
        <div class="bg-white rounded-lg p-6 shadow text-center">
            <p class="text-sm text-gray-500">Total Keluarga</p>
            <p class="text-2xl font-bold text-gray-800">{{ $total_keluarga }}</p>
        </div>

        <!-- Total RT -->
        <div class="bg-white rounded-lg p-6 shadow text-center">
            <p class="text-sm text-gray-500">Total RT</p>
            <p class="text-2xl font-bold text-gray-800">{{ $total_rt }}</p>
        </div>

        <!-- Total RW -->
        <div class="bg-white rounded-lg p-6 shadow text-center">
            <p class="text-sm text-gray-500">Total RW</p>
            <p class="text-2xl font-bold text-gray-800">{{ $total_rw }}</p>
        </div>
    </div>

    <!-- 🔹 Tombol menuju halaman perangkat & struktur -->
    <div class="mt-8 flex justify-center gap-4">
        <a href="{{ route('admin.perangkat.index') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
            Kelola Data Perangkat Desa
        </a>

        <a href="{{ route('admin.struktur.index') }}"
           class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
            Kelola Struktur Organisasi
        </a>
        <a href="{{ route('admin.penduduk.index') }}"
   class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
   Kelola Data Penduduk
</a>

    </div>
</div>
@endsection
