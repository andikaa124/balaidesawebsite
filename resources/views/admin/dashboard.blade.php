@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Dashboard Admin</h1>

    <!-- Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Penduduk -->
        <div class="bg-white rounded-lg shadow p-6 text-center border border-gray-100">
            <p class="text-sm text-gray-500">Total Penduduk</p>
            <p class="text-3xl font-bold text-blue-600">{{ $total_penduduk }}</p>
        </div>

        <!-- Total Keluarga -->
        <div class="bg-white rounded-lg shadow p-6 text-center border border-gray-100">
            <p class="text-sm text-gray-500">Total Keluarga</p>
            <p class="text-3xl font-bold text-blue-600">{{ $total_keluarga }}</p>
        </div>

        <!-- Total RT -->
        <div class="bg-white rounded-lg shadow p-6 text-center border border-gray-100">
            <p class="text-sm text-gray-500">Total RT</p>
            <p class="text-3xl font-bold text-blue-600">{{ $total_rt }}</p>
        </div>

        <!-- Total RW -->
        <div class="bg-white rounded-lg shadow p-6 text-center border border-gray-100">
            <p class="text-sm text-gray-500">Total RW</p>
            <p class="text-3xl font-bold text-blue-600">{{ $total_rw }}</p>
        </div>
    </div>

    <!-- Tombol navigasi -->
    <div class="flex flex-wrap justify-center gap-4 mt-8">
        <a href="{{ route('admin.perangkat.index') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
           Kelola Data Perangkat Desa
        </a>

    </div>
</div>
@endsection
