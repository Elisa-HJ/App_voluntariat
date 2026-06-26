<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Completează profilul de voluntar
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm p-8">
                <form method="POST" action="{{ route('volunteer.profile.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="nume" class="block text-sm font-medium text-gray-700">Nume</label>
                        <input type="text" name="nume" id="nume" value="{{ old('nume') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('nume')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="prenume" class="block text-sm font-medium text-gray-700">Prenume</label>
                        <input type="text" name="prenume" id="prenume" value="{{ old('prenume') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('prenume')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="data_nasterii" class="block text-sm font-medium text-gray-700">Data nașterii</label>
                        <input type="date" name="data_nasterii" id="data_nasterii" value="{{ old('data_nasterii') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('data_nasterii')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nr_telefon" class="block text-sm font-medium text-gray-700">Număr telefon</label>
                        <input type="text" name="nr_telefon" id="nr_telefon" value="{{ old('nr_telefon') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('nr_telefon')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="imagine" class="block text-sm font-medium text-gray-700">Imagine profil</label>
                        <input type="file" name="imagine" id="imagine"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('imagine')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-gray-900 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                        Salvează profilul
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>