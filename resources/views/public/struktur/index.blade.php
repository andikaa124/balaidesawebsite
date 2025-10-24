<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Struktur Organisasi Desa</h2>
    </x-slot>

    <div class="grid md:grid-cols-3 gap-6 p-6">
        @forelse($items as $item)
            <div class="bg-white shadow rounded p-4 text-center">
                @if($item->foto)
                    <img src="{{ asset('storage/'.$item->foto) }}"
                         alt="{{ $item->nama }}"
                         class="w-32 h-32 object-cover rounded-full mx-auto mb-3">
                @else
                    {{-- Foto default kalau kosong --}}
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($item->nama) }}&background=random"
                         alt="{{ $item->nama }}"
                         class="w-32 h-32 rounded-full mx-auto mb-3">
                @endif

                <h3 class="font-bold">{{ $item->nama }}</h3>
                <p class="text-gray-600">{{ $item->jabatan }}</p>

                <a href="{{ route('struktur.show', $item->id) }}"
                   class="text-blue-600 hover:underline">
                    Detail
                </a>
            </div>
        @empty
            <p class="col-span-3 text-center text-gray-500">Belum ada data struktur organisasi.</p>
        @endforelse
    </div>
</x-app-layout>
