<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $project->judul }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <div class="bg-white p-6 rounded shadow">
                <p class="text-sm text-gray-500">{{ $project->kategori }} · oleh {{ $project->client->name }}</p>
                <p class="mt-3 whitespace-pre-line">{{ $project->deskripsi }}</p>
                <p class="mt-3">Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }}</p>
                <p>Batas lelang: {{ $project->batas_lelang->format('d M Y') }}</p>
                <p>Status: <strong>{{ $project->status }}</strong></p>
            </div>

            @php
                $user = auth()->user();
                $alreadyBid = $project->bids->contains('developer_id', $user->id);
            @endphp

            @if ($user->role === 'developer' && $project->isBiddingOpen() && ! $alreadyBid)
                <form method="POST" action="{{ route('bids.store', $project) }}" class="bg-white p-6 rounded shadow space-y-4">
                    @csrf
                    <h3 class="font-semibold">Ajukan Penawaran</h3>

                    <div>
                        <x-input-label for="harga" value="Harga (Rp)" />
                        <x-text-input id="harga" name="harga" type="number" min="1" class="block mt-1 w-full" :value="old('harga')" required />
                        <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="durasi" value="Durasi (hari)" />
                        <x-text-input id="durasi" name="durasi" type="number" min="1" class="block mt-1 w-full" :value="old('durasi')" required />
                        <x-input-error :messages="$errors->get('durasi')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="proposal" value="Proposal" />
                        <textarea id="proposal" name="proposal" rows="4" required
                                  class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('proposal') }}</textarea>
                        <x-input-error :messages="$errors->get('proposal')" class="mt-2" />
                    </div>

                    <x-primary-button>Kirim Penawaran</x-primary-button>
                </form>
            @endif

            <div class="bg-white p-6 rounded shadow">
                <h3 class="font-semibold mb-3">Penawaran ({{ $project->bids->count() }})</h3>

                @forelse ($project->bids as $bid)
                    <div class="border-t py-3">
                        <p>
                            <strong>{{ $bid->developer->name }}</strong>
                            · Rp {{ number_format($bid->harga, 0, ',', '.') }} · {{ $bid->durasi }} hari
                            @if ($bid->is_winner)
                                <span class="ml-2 px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded">Pemenang</span>
                            @endif
                        </p>
                        <p class="text-sm whitespace-pre-line">{{ $bid->proposal }}</p>

                        @php $avg = $averages->get($bid->developer_id); @endphp
                        @if ($avg)
                            <p class="text-xs text-gray-500 mt-1">
                                Rating developer: ★ {{ number_format($avg->avg_score, 1) }} ({{ $avg->total }} ulasan)
                            </p>
                        @endif

                        @if ($bid->is_winner)
                            @if ($bid->rating)
                                <div class="mt-2 p-3 bg-yellow-50 rounded text-sm">
                                    <p>Rating untuk proyek ini: <strong>{{ $bid->rating->score }}/5</strong></p>
                                    @if ($bid->rating->comment)
                                        <p class="whitespace-pre-line">{{ $bid->rating->comment }}</p>
                                    @endif
                                </div>
                            @elseif ($user->id === $project->client_id)
                                <form method="POST" action="{{ route('ratings.store', [$project, $bid]) }}" class="mt-2 p-3 bg-gray-50 rounded space-y-3">
                                    @csrf
                                    <h4 class="font-semibold text-sm">Beri Rating Developer</h4>

                                    <div>
                                        <x-input-label for="score-{{ $bid->id }}" value="Nilai (1-5)" />
                                        <select id="score-{{ $bid->id }}" name="score" required
                                                class="block mt-1 border-gray-300 rounded-md shadow-sm">
                                            <option value="">Pilih nilai</option>
                                            @for ($i = 5; $i >= 1; $i--)
                                                <option value="{{ $i }}" @selected(old('score') == $i)>{{ $i }} ★</option>
                                            @endfor
                                        </select>
                                        <x-input-error :messages="$errors->get('score')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="comment-{{ $bid->id }}" value="Komentar (opsional)" />
                                        <textarea id="comment-{{ $bid->id }}" name="comment" rows="2" maxlength="500"
                                                  class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('comment') }}</textarea>
                                        <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                                    </div>

                                    <x-primary-button>Kirim Rating</x-primary-button>
                                </form>
                            @endif
                        @endif

                        @if ($user->id === $project->client_id && $project->status === 'terbuka')
                            <form method="POST" action="{{ route('bids.award', [$project, $bid]) }}" class="mt-2">
                                @csrf
                                <x-primary-button>Pilih Pemenang</x-primary-button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p>Belum ada penawaran.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
