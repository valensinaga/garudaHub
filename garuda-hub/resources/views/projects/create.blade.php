<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pasang Proyek</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('projects.store') }}" class="bg-white p-6 rounded shadow space-y-4">
                @csrf

                <div>
                    <x-input-label for="judul" value="Judul" />
                    <x-text-input id="judul" name="judul" class="block mt-1 w-full" :value="old('judul')" required />
                    <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="deskripsi" value="Deskripsi" />
                    <textarea id="deskripsi" name="deskripsi" rows="5" required
                              class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('deskripsi') }}</textarea>
                    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="kategori" value="Kategori" />
                    <x-text-input id="kategori" name="kategori" class="block mt-1 w-full" :value="old('kategori')" required />
                    <x-input-error :messages="$errors->get('kategori')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="budget_min" value="Budget minimum (Rp)" />
                    <x-text-input id="budget_min" name="budget_min" type="number" min="0" class="block mt-1 w-full" :value="old('budget_min')" required />
                    <x-input-error :messages="$errors->get('budget_min')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="budget_max" value="Budget maksimum (Rp)" />
                    <x-text-input id="budget_max" name="budget_max" type="number" min="0" class="block mt-1 w-full" :value="old('budget_max')" required />
                    <x-input-error :messages="$errors->get('budget_max')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="batas_lelang" value="Batas lelang" />
                    <x-text-input id="batas_lelang" name="batas_lelang" type="date" class="block mt-1 w-full" :value="old('batas_lelang')" required />
                    <x-input-error :messages="$errors->get('batas_lelang')" class="mt-2" />
                </div>

                <x-primary-button>Simpan</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
