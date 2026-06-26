<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Creează eveniment
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm p-8">
                <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="nume_eveniment" class="block text-sm font-medium text-gray-700">Denumire eveniment</label>
                        <input type="text" name="nume_eveniment" id="nume_eveniment" value="{{ old('nume_eveniment') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('nume_eveniment')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descriere" class="block text-sm font-medium text-gray-700">Descriere</label>
                        <textarea name="descriere" id="descriere" rows="4"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('descriere') }}</textarea>
                        @error('descriere')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="imagine" class="block text-sm font-medium text-gray-700">
                            Poster eveniment
                        </label>

                        <input type="file"
                           name="imagine"
                           id="imagine"
                           accept="image/*"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">

                            @error('imagine')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                    </div>

                    <div class="mb-4">
                        <label for="id_categorie" class="block text-sm font-medium text-gray-700">Categorie</label>
                            <select name="id_categorie" id="id_categorie" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">Selectează categoria</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id_categorie }}" {{ old('id_categorie') == $category->id_categorie ? 'selected' : '' }}>
                                        {{ $category->nume_categorie }}
                                        </option>
                                    @endforeach
                            </select>
                        @error('id_categorie')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="data_start" class="block text-sm font-medium text-gray-700">Data început</label>
                        <input type="date" name="data_start" id="data_start" value="{{ old('data_start', $selectedDate ?? '') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('data_start')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="data_sfarsit" class="block text-sm font-medium text-gray-700">Data sfârșit</label>
                        <input type="date" name="data_sfarsit" id="data_sfarsit" value="{{ old('data_sfarsit', $selectedDate ?? '') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('data_sfarsit')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nr_maxim_participanti" class="block text-sm font-medium text-gray-700">Număr maxim participanți</label>
                        <input type="number" name="nr_maxim_participanti" id="nr_maxim_participanti" value="{{ old('nr_maxim_participanti') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" min="1" required>
                        @error('nr_maxim_participanti')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="judet" class="block text-sm font-medium text-gray-700">Județ</label>
                        <select name="judet" id="judet"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="">Selectează județul</option>
                            @foreach($judete as $judet)
                                <option value="{{ $judet }}" {{ old('judet') == $judet ? 'selected' : '' }}>
                                    {{ $judet }}
                                </option>
                            @endforeach
                        </select>
                        @error('judet')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="oras" class="block text-sm font-medium text-gray-700">Oraș</label>
                        <input type="text" name="oras" id="oras" value="{{ old('oras') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('oras')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="adresa" class="block text-sm font-medium text-gray-700">Adresă</label>
                        <input type="text" name="adresa" id="adresa" value="{{ old('adresa') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('adresa')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="nume_locatie" class="block text-sm font-medium text-gray-700">Nume locație (opțional)</label>
                        <input type="text" name="nume_locatie" id="nume_locatie" value="{{ old('nume_locatie') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('nume_locatie')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-gray-900 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                        Salvează evenimentul
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>