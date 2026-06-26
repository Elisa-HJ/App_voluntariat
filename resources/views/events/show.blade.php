<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalii eveniment
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            
            <div class="bg-white border rounded-lg shadow-sm p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Imaginea(posterul) în stânga -->
                    <div>
                    <img src="{{ $event->imagine ? asset('storage/' . $event->imagine) : 'https://via.placeholder.com/600x400' }}"
                        class="w-full h-80 object-cover rounded-lg">
                    </div>

                    <!-- Detaliile evenimentului în dreapta -->
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800">
                            {{ $event->nume_eveniment }}
                        </h3>

                        <p class="text-gray-600 mt-3">
                            {{ $event->descriere }}
                        </p>

                        <div class="mt-4 space-y-2 text-sm text-gray-700">
                            <p><strong>Perioadă:</strong> {{ $event->data_start }} - {{ $event->data_sfarsit }}</p>

                            @if($event->category)
                                <p><strong>Categorie:</strong> {{ $event->category->nume_categorie }}</p>
                            @endif

                            @if($event->location)
                                <p>
                                    <strong>Locație:</strong>
                                    {{ $event->location->oras }}
                                </p>
                            @endif

                            <p>
                                <strong>Locuri disponibile:</strong>
                                {{ $event->nr_maxim_participanti - $event->participations->count() }} / {{ $event->nr_maxim_participanti }}
                            </p>
                        </div>

                        <!-- Buton pentru înscriere / Statusul -->
                        <div class="mt-6">
                            @if(auth()->user()->rol === 'volunteer')
                                @php
                                    $esteInscris = $event->participations->contains('id_utilizator', auth()->user()->id_utilizator);
                                @endphp

                                @if($esteInscris)
                                    <p class="text-green-600 font-medium">
                                        Ești deja înscris la acest eveniment.
                                    </p>
                                @else
                                    <form method="POST" action="{{ route('participations.store', $event->id_eveniment) }}">
                                        @csrf
                                        <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                                            Înscrie-te
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>

                    </div>
                </div>

                <!-- Harta -->
                <div class="mt-10">
                    <h4 class="text-lg font-semibold mb-3">
                        Unde ne întâlnim?
                    </h4>

                    @php
                        $adresa = urlencode(
                            $event->location->adresa . ' ' .
                            $event->location->oras . ' ' .
                            $event->location->judet
                        );
                    @endphp

                    <iframe
                        width="100%"
                        height="350"
                        style="border:0"
                        loading="lazy"
                        allowfullscreen
                        src="https://www.google.com/maps?q={{ $adresa }}&output=embed">
                    </iframe>

                    <div class="mt-4 flex gap-3">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $adresa }}"
                           target="_blank"
                           class="bg-blue-600 text-white px-4 py-2 rounded">
                            Google Maps
                        </a>

                        <a href="https://waze.com/ul?q={{ $adresa }}"
                           target="_blank"
                           class="bg-purple-600 text-white px-4 py-2 rounded">
                            Waze
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>