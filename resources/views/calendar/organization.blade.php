<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Calendar evenimente
        </h2>
    </x-slot>

    <style>
        .fc-daygrid-day:hover {
            background-color: #f3f4f6;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .fc-daygrid-day {
            position: relative;
        }

        .fc-toolbar-title {
            font-size: 1.25rem !important;
            font-weight: 600;
            color: #1f2937;
        }

        .fc-button {
            background-color: #111827 !important;
            border: none !important;
            box-shadow: none !important;
        }

        .fc-button:hover {
            background-color: #374151 !important;
        }

        .fc-daygrid-event {
            border: none !important;
            border-radius: 6px !important;
            padding: 2px 6px !important;
            font-size: 0.85rem !important;
        }
    </style>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm p-6">
                <div id="calendar" data-create-url="{{ route('events.create') }}"></div>
            </div>
        </div>
    </div>

    <script>
        window.calendarEvents = @json($events);
    </script>
    @vite(['resources/js/calendar.js'])
</x-app-layout>