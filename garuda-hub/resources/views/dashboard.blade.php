<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dasbor ({{ auth()->user()->role }})</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (auth()->user()->role === 'klien')
                <a href="{{ route('projects.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-md">+ Pasang Proyek</a>

                @forelse ($projects as $project)
                    <div class="bg-white p-4 rounded shadow">
                        <a href="{{ route('projects.show', $project) }}" class="font-semibold text-indigo-700">{{ $project->judul }}</a>
                        <p class="text-sm">Status: {{ $project->status }} · {{ $project->bids_count }} penawaran</p>
                    </div>
                @empty
                    <p>Kamu belum memasang proyek.</p>
                @endforelse
            @else
                @forelse ($bids as $bid)
                    <div class="bg-white p-4 rounded shadow">
                        <a href="{{ route('projects.show', $bid->project) }}" class="font-semibold text-indigo-700">{{ $bid->project->judul }}</a>
                        <p class="text-sm">
                            Tawaranmu: Rp {{ number_format($bid->harga, 0, ',', '.') }} · {{ $bid->durasi }} hari ·
                            {{ $bid->is_winner ? 'Menang' : ($bid->project->status === 'terbuka' ? 'Menunggu' : 'Tidak terpilih') }}
                        </p>
                    </div>
                @empty
                    <p>Kamu belum mengajukan penawaran. Lihat <a class="underline" href="{{ route('projects.index') }}">daftar proyek</a>.</p>
                @endforelse
            @endif
        </div>
    </div>
</x-app-layout>
