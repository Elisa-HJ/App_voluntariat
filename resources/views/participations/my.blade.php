@php use Illuminate\Support\Str; @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Evenimentele mele
        </h2>
    </x-slot>

    <div class="py-8 bg-[#f8fbff] min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 border border-green-200 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-6">
                @forelse($participations as $participation)
                    <div class="bg-white border border-[#dbe7f5] rounded-xl shadow-sm p-8 hover:shadow-md transition">

                        
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $participation->event->nume_eveniment }}
                        </h3>

                       
                        <p class="text-gray-600 mt-3 leading-relaxed">
                            {{ Str::limit($participation->event->descriere, 220) }}
                        </p>

                        
                        <div class="mt-5 space-y-1 text-sm text-gray-500">
                            <p>
                                <strong>Data înscrierii:</strong>
                                {{ $participation->data_participare }}
                            </p>

                            <p>
                                <strong>Cod participare:</strong>
                                {{ $participation->cod_participare ?? '-' }}
                            </p>

                            @if($participation->event->organizationProfile)
                                <p>
                                    <strong>Organizație:</strong>
                                    {{ $participation->event->organizationProfile->denumire }}
                                </p>
                            @endif

                            @if($participation->event->location)
                                <p>
                                    <strong>Locație:</strong>
                                    {{ $participation->event->location->nume_locatie ? $participation->event->location->nume_locatie . ', ' : '' }}
                                    {{ $participation->event->location->adresa }},
                                    {{ $participation->event->location->oras }},
                                    {{ $participation->event->location->judet }}
                                </p>
                            @endif
                        </div>

                        
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('tasks.event', $participation->event->id_eveniment) }}"
                               class="bg-[#3e6b99] text-white px-5 py-2 rounded-md hover:bg-[#355c85] transition">
                                Vezi taskurile
                            </a>

                            <form method="POST"
                                  action="{{ route('participations.destroy', $participation->id_participare) }}"
                                  onsubmit="return confirm('Sigur vrei să anulezi înscrierea?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="bg-red-500 text-white px-5 py-2 rounded-md hover:bg-red-600 transition">
                                    Anulează înscrierea
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="bg-white border border-[#dbe7f5] rounded-xl shadow-sm p-8">
                        <p class="text-gray-600">
                            Nu ești înscris la niciun eveniment.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>