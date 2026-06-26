<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Evenimente disponibile
        </h2>
    </x-slot>

    <div class="py-8 bg-[#f8fbff] min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 border border-green-200 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-[#dbe7f5] rounded-3xl shadow-sm p-8 mb-8">
                <form method="GET" action="{{ route('events.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                        <select name="id_categorie" class="rounded-xl border-gray-300 shadow-sm h-12">
                            <option value="">Toate categoriile</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id_categorie }}"
                                    {{ request('id_categorie') == $category->id_categorie ? 'selected' : '' }}>
                                    {{ $category->nume_categorie }}
                                </option>
                            @endforeach
                        </select>

                        <input type="text"
                               name="oras"
                               value="{{ request('oras') }}"
                               placeholder="Oraș"
                               class="rounded-xl border-gray-300 shadow-sm h-12">

                        <input type="date"
                               name="data_start"
                               value="{{ request('data_start') }}"
                               class="rounded-xl border-gray-300 shadow-sm h-12">

                        <input type="date"
                               name="data_sfarsit"
                               value="{{ request('data_sfarsit') }}"
                               class="rounded-xl border-gray-300 shadow-sm h-12">

                        <button type="submit"
                                class="bg-[#1e3a5f] text-white px-5 py-2 rounded-xl hover:bg-[#27496d] h-12 transition font-semibold">
                            Caută
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($events as $event)
                    <a href="{{ route('events.show', $event->id_eveniment) }}" class="block group">
                        <div class="relative bg-white border border-[#dbe7f5] rounded-3xl shadow-sm p-8 hover:shadow-md hover:-translate-y-1 transition h-full overflow-hidden">

                            <div class="absolute inset-0 bg-[#1e3a5f]/75 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                                <span class="text-white text-lg font-semibold">
                                    Află mai multe
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-[#14213d]">
                                {{ $event->nume_eveniment }}
                            </h3>

                            <div class="mt-4 space-y-1 text-sm text-[#5e7288]">
                                <p>
                                    <strong>Perioadă:</strong>
                                    {{ $event->data_start }} - {{ $event->data_sfarsit }}
                                </p>

                                @if($event->location)
                                    <p><strong>Oraș:</strong> {{ $event->location->oras }}</p>
                                @endif

                                @if($event->category)
                                    <p><strong>Categorie:</strong> {{ $event->category->nume_categorie }}</p>
                                @endif

                                <p class="mt-3">
                                    <strong>Locuri disponibile:</strong>
                                    {{ $event->nr_maxim_participanti - $event->participations->count() }}
                                    / {{ $event->nr_maxim_participanti }}
                                </p>
                            </div>

                            @if(auth()->user()->rol === 'volunteer')
                                @php
                                    $esteInscris = $event->participations->contains('id_utilizator', auth()->user()->id_utilizator);
                                @endphp

                                @if($esteInscris)
                                    <p class="mt-4 text-green-600 font-semibold text-sm">
                                        Ești înscris la acest eveniment
                                    </p>
                                @endif
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="bg-white border border-[#dbe7f5] rounded-3xl shadow-sm p-8">
                        <p class="text-[#5e7288]">Nu există evenimente disponibile momentan.</p>
                    </div>0
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>