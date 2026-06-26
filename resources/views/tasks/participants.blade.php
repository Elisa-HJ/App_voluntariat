<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Voluntari înscriși la task
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white border rounded-lg shadow-sm p-8 mb-6">
                <h3 class="text-2xl font-bold text-gray-800">{{ $task->nume_task }}</h3>

                @if($task->event)
                    <p class="text-sm text-gray-500 mt-2">
                        Eveniment: {{ $task->event->nume_eveniment }}
                    </p>
                @endif

                <p class="text-sm text-gray-500">
                    Voluntari înscriși: {{ $task->assignments->count() }} / {{ $task->nr_necesar_voluntari }}
                </p>
            </div>

            <div class="bg-white border rounded-lg shadow-sm p-8">
                @if($task->assignments->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border text-left">Nume</th>
                                    <th class="px-4 py-2 border text-left">Prenume</th>
                                    <th class="px-4 py-2 border text-left">Email</th>
                                    <th class="px-4 py-2 border text-left">Telefon</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($task->assignments as $assignment)
                                    <tr>
                                        <td class="px-4 py-2 border">
                                            {{ $assignment->user->volunteerProfile->nume ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border">
                                            {{ $assignment->user->volunteerProfile->prenume ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border">
                                            {{ $assignment->user->email ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border">
                                            {{ $assignment->user->volunteerProfile->nr_telefon ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-600">Nu există voluntari înscriși la acest task.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>