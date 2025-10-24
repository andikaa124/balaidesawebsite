@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Data Penduduk</h1>

    <a href="{{ route('admin.penduduk.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Penduduk</a>

    <table class="min-w-full bg-white border">
        <thead>
            <tr class="bg-gray-100">
                <th class="py-2 px-4 border">Nama</th>
                <th class="py-2 px-4 border">NIK</th>
                <th class="py-2 px-4 border">Jenis Kelamin</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penduduk as $p)
                <tr>
                    <td class="py-2 px-4 border">{{ $p->nama }}</td>
                    <td class="py-2 px-4 border">{{ $p->nik }}</td>
                    <td class="py-2 px-4 border">{{ $p->jenis_kelamin }}</td>
                    <td class="py-2 px-4 border text-center">
                        <form action="{{ route('admin.penduduk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
