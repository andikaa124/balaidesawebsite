@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <div class="bg-white rounded-2xl shadow p-8 border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Struktur Organisasi
        </h2>

        <form action="{{ route('admin.struktur.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Nama</label>
                <input type="text" name="nama" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400" placeholder="Masukkan nama lengkap" required>
            </div>

            <!-- Jabatan -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Jabatan</label>
                <input type="text" name="jabatan" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400" placeholder="Masukkan jabatan" required>
            </div>

            <!-- Foto -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Foto</label>
                <input type="file" name="foto" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100">
                <p class="text-sm text-gray-500 mt-1">Ukuran maksimal 2 MB</p>
            </div>

            <!-- Keterangan -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400" placeholder="Tuliskan keterangan tambahan jika ada..."></textarea>
            </div>

            <!-- Tombol -->
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('admin.struktur.index') }}" class="px-5 py-2 rounded-lg border text-gray-700 hover:bg-gray-100 transition-all duration-150">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow transition-all duration-150">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
