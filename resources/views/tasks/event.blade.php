<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Taskuri
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 border border-green-200 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border rounded-lg shadow-sm p-8 mb-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $event->nume_eveniment }}</h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Perioadă: {{ $event->data_start }} - {{ $event->data_sfarsit }}
                        </p>
                        @if($event->location)
                            <p class="text-sm text-gray-500">
                                Locație:
                                {{ $event->location->nume_locatie ? $event->location->nume_locatie . ', ' : '' }}
                                {{ $event->location->adresa }},
                                {{ $event->location->oras }},
                                {{ $event->location->judet }}
                            </p>
                        @endif
                    </div>

                    @if(auth()->user()->rol === 'organization')
                        <a href="{{ route('tasks.create', $event->id_eveniment) }}"
                           class="bg-green-600 text-white px-5 py-2 rounded-md hover:bg-green-700">
                            Adaugă task
                        </a>
                    @endif
                </div>
            </div>

            <div class="bg-white border rounded-lg shadow-sm p-8">
                @forelse($event->tasks as $task)
                    @php
                        $esteInscrisLaTask = $task->assignments->contains('id_utilizator', auth()->user()->id_utilizator);
                        $taskAssignment = $task->assignments->firstWhere('id_utilizator', auth()->user()->id_utilizator);
                        $locuriRamase = $task->nr_necesar_voluntari - $task->assignments->count();
                    @endphp

                    <div class="border p-4 mb-4 rounded">
                        <h4 class="font-semibold text-lg">{{ $task->nume_task }}</h4>

                        <p class="text-sm text-gray-600 mt-1">
                            {{ $task->descriere_task }}
                        </p>

                        @if(auth()->user()->rol === 'organization')
                            <p class="text-sm text-gray-500 mt-3">
                                Voluntari înscriși: {{ $task->assignments->count() }} / {{ $task->nr_necesar_voluntari }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="{{ route('tasks.participants', $task->id_task) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                    Vezi voluntarii
                                </a>

                                <a href="{{ route('tasks.edit', $task->id_task) }}" class="bg-gray-900 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                                    Editează
                                </a>

                                <form method="POST" action="{{ route('tasks.destroy', $task->id_task) }}" onsubmit="return confirm('Sigur vrei să ștergi acest task?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                                        Șterge
                                    </button>
                                </form>
                            </div>
                        @endif

                        @if(auth()->user()->rol === 'volunteer')
                            @if($esteInscrisLaTask)
                                <p class="text-green-600 mt-2">
                                    Ești înscris la acest task.
                                </p>

                                <form method="POST"
                                      action="{{ route('tasks.unassign', $taskAssignment->id_task_assignment) }}"
                                      class="mt-2">
                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-600 text-white px-4 py-2 rounded">
                                        Renunță
                                    </button>
                                </form>

                            @elseif($locuriRamase > 0)
                                <form method="POST"
                                      action="{{ route('tasks.assign', $task->id_task) }}"
                                      class="mt-2">
                                    @csrf

                                    <button class="bg-gray-900 text-white px-4 py-2 rounded">
                                        Alege task
                                    </button>
                                </form>
                            @else
                                <p class="text-red-600 mt-2">
                                    Task ocupat.
                                </p>
                            @endif
                        @endif
                    </div>
                @empty
                    <p class="text-gray-600">Nu există taskuri.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>