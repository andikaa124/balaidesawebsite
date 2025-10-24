@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Struktur Organisasi</h1>
    <a href="{{ route('admin.struktur.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Data</a>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 mt-3 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full border mt-4">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2">No</th>
                <th class="p-2">Nama</th>
                <th class="p-2">Jabatan</th>
                <th class="p-2">Foto</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr class="border-t">
                    <td class="p-2">{{ $loop->iteration }}</td>
                    <td class="p-2">{{ $item->nama }}</td>
                    <td class="p-2">{{ $item->jabatan }}</td>
                    <td class="p-2">
                        @if($item->foto)
                            <img src="{{ asset('storage/'.$item->foto) }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-500">Tidak ada foto</span>
                        @endif
                    </td>
                    <td class="p-2">
                        <a href="{{ route('admin.struktur.edit', $item->id) }}" class="text-blue-600 hover:underline">Edit</a> |
                        <form action="{{ route('admin.struktur.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus data ini?')" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
