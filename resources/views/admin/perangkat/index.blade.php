@extends('admin.layout')

@section('content')
<h1 class="text-xl font-bold mb-4">Daftar Perangkat Desa</h1>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
@endif

<form method="GET" action="{{ route('admin.perangkat.index') }}" class="mb-4 flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama perangkat..." class="border rounded p-2 w-1/3">
    <button class="bg-blue-500 text-white px-4 py-2 rounded">Cari</button>
    <a href="{{ route('admin.perangkat.index') }}" class="bg-gray-300 px-4 py-2 rounded">Reset</a>
</form>

<a href="{{ route('admin.perangkat.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">Tambah Perangkat</a>

<table class="w-full mt-4 border-collapse border">
    <thead>
        <tr class="bg-gray-100">
            <th class="border p-2">No</th>
            <th class="border p-2">Nama</th>
            <th class="border p-2">Jabatan</th>
            <th class="border p-2">Foto</th>
            <th class="border p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perangkat as $index => $item)
            <tr>
                <td class="border p-2">{{ $perangkat->firstItem() + $index }}</td>
                <td class="border p-2">{{ $item->nama }}</td>
                <td class="border p-2">{{ $item->jabatan }}</td>
                <td class="border p-2">
                    @if($item->foto)
                        <img src="{{ asset('storage/'.$item->foto) }}" width="50">
                    @endif
                </td>
                <td class="border p-2">
                    <a href="{{ route('admin.perangkat.edit', $item->id) }}" class="text-blue-600">Edit</a> |
                    <form action="{{ route('admin.perangkat.destroy', $item->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin ingin menghapus?')" class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center p-2">Belum ada data</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">{{ $perangkat->appends(['search' => request('search')])->links() }}</div>
@endsection
