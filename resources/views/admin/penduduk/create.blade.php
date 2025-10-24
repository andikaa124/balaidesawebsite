@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Tambah Penduduk</h1>

    <form action="{{ route('admin.penduduk.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block font-semibold">Nama</label>
            <input type="text" name="nama" class="border rounded px-3 py-2 w-full" required>
        </div>
        <div>
            <label class="block font-semibold">NIK</label>
            <input type="text" name="nik" class="border rounded px-3 py-2 w-full" required>
        </div>
        <div>
            <label class="block font-semibold">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="border rounded px-3 py-2 w-full">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('admin.penduduk.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </form>
</div>
@endsection
