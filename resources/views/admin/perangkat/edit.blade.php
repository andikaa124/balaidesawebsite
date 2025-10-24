@extends('admin.layout')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Perangkat</h1>

<form action="{{ route('admin.perangkat.update', $perangkat->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label>Nama:</label>
        <input type="text" name="nama" value="{{ $perangkat->nama }}" class="border p-2 w-full" required>
    </div>
    <div>
        <label>Jabatan:</label>
        <input type="text" name="jabatan" value="{{ $perangkat->jabatan }}" class="border p-2 w-full" required>
    </div>
    <div>
        <label>Foto:</label>
        @if($perangkat->foto)
            <img src="{{ asset('storage/'.$perangkat->foto) }}" width="80" class="mb-2">
        @endif
        <input type="file" name="foto" class="border p-2 w-full">
    </div>
    <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    <a href="{{ route('admin.perangkat.index') }}" class="bg-gray-300 px-4 py-2 rounded">Kembali</a>
</form>
@endsection
