<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Struktur Organisasi - Balai Desa Rajeg Mulya</h2>
    </x-slot>

    <div class="container mx-auto p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($items as $item)
                <div class="border rounded p-4 shadow-sm">
                    @if($item->foto)
                        <img src="{{ asset('storage/'.$item->foto) }}" 
                             alt="{{ $item->nama }}" 
                             class="w-full h-48 object-cover rounded mb-2">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($item->nama) }}&background=random"
                             alt="{{ $item->nama }}"
                             class="w-full h-48 object-cover rounded mb-2">
                    @endif

                    <h2 class="font-semibold">{{ $item->nama }}</h2>
                    <div class="text-sm text-gray-600">{{ $item->jabatan }}</div>
                    <p class="mt-2 text-sm">
                        {{ \Illuminate\Support\Str::limit($item->keterangan, 120) }}
                    </p>
                    <a href="{{ route('struktur.show', $item->id) }}" class="inline-block mt-2 text-blue-600">Detail</a>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
