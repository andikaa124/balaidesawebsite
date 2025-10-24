@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold mb-6">👀 Detail Perangkat</h1>

<div class="space-y-4">
    <div>
        <label class="block text-gray-500 text-sm">Nama Perangkat:</label>
        <p class="text-lg font-semibold">{{ $perangkat->nama }}</p>
    </div>

    <div>
        <label class="block text-gray-500 text-sm">Jenis:</label>
        <p class="text-lg font-semibold">{{ $perangkat->jenis }}</p>
    </div>
</div>

<div class="mt-6">
    <a href="{{ route('admin.perangkat.edit', $perangkat->id) }}" class="btn btn-warning">✏️ Edit</a>
    <a href="{{ route('admin.perangkat.index') }}" class="btn btn-ghost">⬅️ Kembali</a>
</div>
@endsection
