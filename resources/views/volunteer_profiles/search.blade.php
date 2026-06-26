<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Căutare profile
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm p-8">
                <form method="GET" action="{{ route('profiles.search') }}" class="mb-6">
                    <div class="flex gap-3">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Caută după nume, prenume, telefon..."
                               class="w-full rounded-md border-gray-300 shadow-sm">

                        <button type="submit"
                                class="bg-gray-900 text-white px-5 py-2 rounded-md hover:bg-gray-700">
                            Caută
                        </button>
                    </div>
                </form>

                @forelse($profiles as $profile)
                    <div class="border-b py-4">
                        <h4 class="text-lg font-semibold">
                            {{ $profile->nume }} {{ $profile->prenume }}
                        </h4>
                        <p class="text-gray-600">{{ $profile->user->email ?? '-' }}</p>
                        <p class="text-sm text-gray-500">Telefon: {{ $profile->nr_telefon ?? '-' }}</p>
                    </div>
                @empty
                    <p class="text-gray-600">Nu s-au găsit profile.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>