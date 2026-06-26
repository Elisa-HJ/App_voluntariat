<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-extrabold text-[#1e3a5f] tracking-tight">
            Evenimente
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 border border-green-200 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex flex-wrap gap-3">
            <a href="{{ route('admin.events') }}"
               class="px-5 py-2 rounded-xl font-semibold transition
                {{ request('categorie') ? 'bg-white text-[#3e6b99] border border-[#b9d4f0]' : 'bg-[#3e6b99] text-white' }}">
                    Toate
            </a>

            @foreach($categories as $cat)
                <a href="{{ route('admin.events', ['categorie' => $cat->id_categorie]) }}"
                   class="px-5 py-2 rounded-xl font-semibold transition
                   {{ request('categorie') == $cat->id_categorie
                   ? 'bg-[#3e6b99] text-white'
                   : 'bg-white text-[#3e6b99] border border-[#b9d4f0]' }}">
                    {{ $cat->nume_categorie }}
                </a>
            @endforeach
        </div>

        <div class="bg-white rounded-3xl border border-[#dbe7f5] shadow-sm p-8 overflow-x-auto">
            <table class="min-w-full border border-[#e6eef8]">
                <thead class="bg-[#f8fbff]">
                    <tr>
                        <th class="px-4 py-3 border text-left">ID</th>
                        <th class="px-4 py-3 border text-left">Eveniment</th>
                        <th class="px-4 py-3 border text-left">ONG</th>
                        <th class="px-4 py-3 border text-left">Categorie</th>
                        <th class="px-4 py-3 border text-left">Oraș</th>
                        <th class="px-4 py-3 border text-left">Acțiuni</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($events as $event)
                        <tr>
                            <td class="px-4 py-3 border">{{ $event->id_eveniment }}</td>
                            <td class="px-4 py-3 border">{{ $event->nume_eveniment }}</td>
                            <td class="px-4 py-3 border">{{ $event->organizationProfile->denumire ?? '-' }}</td>
                            <td class="px-4 py-3 border">{{ $event->category->nume_categorie ?? '-' }}</td>
                            <td class="px-4 py-3 border">{{ $event->location->oras ?? '-' }}</td>

                            <td class="px-4 py-3 border">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('events.show', $event->id_eveniment) }}"
                                       class="bg-[#3e6b99] text-white px-4 py-2 rounded-xl hover:bg-[#355c85]">
                                        Vezi eveniment
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.events.destroy', $event->id_eveniment) }}"
                                          onsubmit="return confirm('Sigur vrei să ștergi acest eveniment?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600">
                                            Șterge
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>