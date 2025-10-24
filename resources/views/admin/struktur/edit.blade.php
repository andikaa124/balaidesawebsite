@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Edit Struktur</h1>

    <form action="{{ route('admin.struktur.update', $struktur->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $struktur->nama) }}" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-semibold">Jabatan</label>
            <input type="text" name="jabatan" value="{{ old('jabatan', $struktur->jabatan) }}" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-semibold">Foto</label>
            @if($struktur->foto)
                <img src="{{ asset('storage/'.$struktur->foto) }}" class="w-32 h-32 object-cover mb-2 rounded">
            @endif
            <input type="file" name="foto" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-semibold">Keterangan</label>
            <textarea name="keterangan" class="w-full border rounded p-2">{{ old('keterangan', $struktur->keterangan) }}</textarea>
        </div>

        <div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
            <a href="{{ route('admin.struktur.index') }}" class="ml-2 text-gray-600">Batal</a>
        </div>
    </form>
</div>
@endsection
