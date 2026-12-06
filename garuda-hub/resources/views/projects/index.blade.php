<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Proyek</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <form method="GET" action="{{ route('projects.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, deskripsi, atau kategori"
                       class="flex-1 border-gray-300 rounded-md shadow-sm">
                <x-primary-button>Cari</x-primary-button>
            </form>

            @if (auth()->user()->role === 'klien')
                <a href="{{ route('projects.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-md">+ Pasang Proyek</a>
            @endif

            <div class="grid gap-4 md:grid-cols-3">
                @forelse ($projects as $project)
                    <div class="bg-white p-4 rounded shadow">
                        <a href="{{ route('projects.show', $project) }}" class="font-semibold text-indigo-700">{{ $project->judul }}</a>
                        <p class="text-sm text-gray-500">{{ $project->kategori }} · oleh {{ $project->client->name }}</p>
                        <p class="mt-2">Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }}</p>
                        <p class="text-sm">Batas: {{ $project->batas_lelang->format('d M Y') }}</p>
                        <p class="text-sm">Status: {{ $project->status }} · {{ $project->bids_count }} penawaran</p>
                    </div>
                @empty
                    <p>Tidak ada proyek.</p>
                @endforelse
            </div>

            {{ $projects->links() }}
        </div>
    </div>
</x-app-layout>
