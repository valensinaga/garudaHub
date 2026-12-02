<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel Admin</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <p>Pengguna: {{ $users->count() }} · Proyek: {{ $projects->count() }} · Penawaran: {{ $bidCount }}</p>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold mb-2">Pengguna</h3>
                @foreach ($users as $u)
                    <p class="text-sm">{{ $u->name }} · {{ $u->email }} · {{ $u->role }}</p>
                @endforeach
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold mb-2">Proyek</h3>
                @foreach ($projects as $p)
                    <div class="flex items-center justify-between border-t py-2">
                        <span>{{ $p->judul }} ({{ $p->client->name }}, {{ $p->bids_count }} penawaran, {{ $p->status }})</span>
                        <form method="POST" action="{{ route('admin.projects.destroy', $p) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 underline text-sm">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
