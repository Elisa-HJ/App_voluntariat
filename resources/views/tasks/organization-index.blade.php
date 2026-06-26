<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Taskuri
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    Alege evenimentul pentru care vrei să gestionezi taskurile
                </h3>

                <form method="GET" action="{{ route('tasks.organization.index') }}" class="mb-8">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Nume, locație, categorie..."
                               class="rounded-md border-gray-300 shadow-sm">

                        <input type="date"
                               name="data_start"
                               value="{{ request('data_start') }}"
                               class="rounded-md border-gray-300 shadow-sm">

                        <input type="date"
                               name="data_sfarsit"
                               value="{{ request('data_sfarsit') }}"
                               class="rounded-md border-gray-300 shadow-sm">

                        <button type="submit"
                                class="bg-gray-900 text-white px-5 py-2 rounded-md hover:bg-gray-700">
                            Caută
                        </button>
                    </div>
                </form>

                @forelse($events as $event)
                    <div class="border-b py-4 flex items-center justify-between">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800">{{ $event->nume_eveniment }}</h4>

                            <p class="text-sm text-gray-500">
                                {{ $event->data_start }} - {{ $event->data_sfarsit }}
                            </p>

                            @if($event->location)
                                <p class="text-sm text-gray-500">
                                    Locație:
                                    {{ $event->location->oras }},
                                    {{ $event->location->judet }}
                                </p>
                            @endif

                            @if($event->category)
                                <p class="text-sm text-gray-500">
                                    Categorie: {{ $event->category->nume_categorie }}
                                </p>
                            @endif
                        </div>

                        <a href="{{ route('tasks.event', $event->id_eveniment) }}"
                           class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700">
                            Vezi taskurile
                        </a>
                    </div>
                @empty
                    <p class="text-gray-600">Nu ai evenimente create încă.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>