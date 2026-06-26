<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Completează profilul organizației
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm p-8">
                <form method="POST" action="{{ route('organization.profile.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label for="denumire" class="block text-sm font-medium text-gray-700">Denumire</label>
                        <input type="text" name="denumire" id="denumire" value="{{ old('denumire') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('denumire')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="forma_juridica" class="block text-sm font-medium text-gray-700">Formă juridică</label>
                        <input type="text" name="forma_juridica" id="forma_juridica" value="{{ old('forma_juridica') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('forma_juridica')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="sediu_social" class="block text-sm font-medium text-gray-700">Sediu social</label>
                        <input type="text" name="sediu_social" id="sediu_social" value="{{ old('sediu_social') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('sediu_social')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="raf" class="block text-sm font-medium text-gray-700">RAF</label>
                        <input type="text" name="raf" id="raf" value="{{ old('raf') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('raf')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cif" class="block text-sm font-medium text-gray-700">CIF</label>
                        <input type="text" name="cif" id="cif" value="{{ old('cif') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('cif')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cont_bancar" class="block text-sm font-medium text-gray-700">Cont bancar</label>
                        <input type="text" name="cont_bancar" id="cont_bancar" value="{{ old('cont_bancar') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('cont_bancar')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="logo" class="block text-sm font-medium text-gray-700">Logo</label>
                        <input type="file" name="logo" id="logo"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('logo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-gray-900 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                        Salvează profilul organizației
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>