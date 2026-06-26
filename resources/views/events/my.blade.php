<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Evenimentele mele
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 border border-green-200 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border rounded-lg shadow-sm p-8">
                <form method="GET" action="{{ route('events.my') }}" class="mb-8">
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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($events as $event)
                        <div class="bg-white border rounded-lg shadow-sm p-6 hover:shadow-lg hover:-translate-y-1 transition transform h-full">
                            <h3 class="text-lg font-bold text-gray-800">
                                {{ $event->nume_eveniment }}
                            </h3>

                            <p class="text-sm text-gray-600 mt-2">
                                Perioadă: {{ $event->data_start }} - {{ $event->data_sfarsit }}
                            </p>

                            @if($event->location)
                                <p class="text-sm text-gray-600">
                                    Oraș: {{ $event->location->oras }}
                                </p>
                            @endif

                            @if($event->category)
                                <p class="text-sm text-gray-600">
                                    Categorie: {{ $event->category->nume_categorie }}
                                </p>
                            @endif

                            <p class="text-sm text-gray-500 mt-2">
                                Locuri ocupate: {{ $event->participations->count() }} / {{ $event->nr_maxim_participanti }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="{{ route('events.show', $event->id_eveniment) }}"
                                   class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
                                    Detalii
                                </a>

                                <a href="{{ route('events.edit', $event->id_eveniment) }}"
                                   class="bg-gray-900 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                                    Editează
                                </a>

                                <a href="{{ route('events.participants', $event->id_eveniment) }}"
                                   class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                    Participanți
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600">Nu ai publicat încă niciun eveniment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>