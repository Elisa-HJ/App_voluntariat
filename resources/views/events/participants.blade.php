<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight no-print">
            Participanți înscriși
        </h2>
    </x-slot>

    <style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 5mm;
        }

        html, body {
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
            height: auto !important;
        }

        body * {
            visibility: hidden !important;
        }

        .print-area,
        .print-area * {
            visibility: visible !important;
        }

        .print-area {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            background: white !important;
        }

        .no-print {
            display: none !important;
        }

        .overflow-x-auto {
            overflow: visible !important;
        }

        .print-title {
            display: block !important;
            margin: 0 0 8px 0 !important;
        }

        h1 {
            font-size: 16px !important;
            margin: 0 0 8px 0 !important;
            padding: 0 !important;
            font-weight: bold !important;
        }

        table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 9px !important;
            margin: 0 !important;
        }

        th, td {
            border: 1px solid #000 !important;
            padding: 2px 4px !important;
            text-align: left !important;
            vertical-align: top !important;
            line-height: 1.1 !important;
        }

        p {
            margin: 0 !important;
            padding: 0 !important;
        }
    }
    </style>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm p-8 print-area">
                <div class="flex items-center justify-between flex-wrap gap-4 mb-6 no-print">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $event->nume_eveniment }}</h3>
                        <p class="text-gray-600">{{ $event->descriere }}</p>
                    </div>

                    <button onclick="window.print()"
                            class="bg-gray-900 text-white px-5 py-2 rounded-md hover:bg-gray-700">
                        Printează lista
                    </button>
                </div>

                <div class="hidden print:block print-title">
                    <h1>
                        {{ $event->nume_eveniment }}
                    </h1>
                </div>

                @if($event->participations->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border text-left">Nume</th>
                                    <th class="px-4 py-2 border text-left">Prenume</th>
                                    <th class="px-4 py-2 border text-left">Telefon</th>
                                    <th class="px-4 py-2 border text-left">Cod</th>
                                    <th class="px-4 py-2 border text-left">Task</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($event->participations as $participation)
                                    @php
                                        $taskAles = null;

                                        foreach ($event->tasks as $task) {
                                            $assignment = $task->assignments->firstWhere('id_utilizator', $participation->id_utilizator);
                                            if ($assignment) {
                                                $taskAles = $task->nume_task;
                                                break;
                                            }
                                        }
                                    @endphp

                                    <tr>
                                        <td class="px-4 py-2 border">
                                            {{ $participation->user->volunteerProfile->nume ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border">
                                            {{ $participation->user->volunteerProfile->prenume ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border">
                                            {{ $participation->user->volunteerProfile->nr_telefon ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border">
                                            {{ $participation->cod_participare ?? '-' }}
                                        </td>
                                        <td class="px-4 py-2 border">
                                            {{ $taskAles ?? 'Task nealocat' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-600">Nu există încă participanți înscriși la acest eveniment.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>