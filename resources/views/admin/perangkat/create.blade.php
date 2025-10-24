@extends('admin.layout')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Perangkat</h1>

<form action="{{ route('admin.perangkat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
        <label>Nama:</label>
        <input type="text" name="nama" class="border p-2 w-full" required>
    </div>
    <div>
        <label>Jabatan:</label>
        <input type="text" name="jabatan" class="border p-2 w-full" required>
    </div>
    <div>
        <label>Foto:</label>
        <input type="file" name="foto" class="border p-2 w-full">
    </div>
    <button class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
    <a href="{{ route('admin.perangkat.index') }}" class="bg-gray-300 px-4 py-2 rounded">Batal</a>
</form>
@endsection
