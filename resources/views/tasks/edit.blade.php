<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editează taskul
        </h2>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border rounded-lg shadow-sm p-8">
                <form method="POST" action="{{ route('tasks.update', $task->id_task) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label for="nume_task" class="block text-sm font-medium text-gray-700">Nume task</label>
                        <input type="text" name="nume_task" id="nume_task"
                               value="{{ old('nume_task', $task->nume_task) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label for="descriere_task" class="block text-sm font-medium text-gray-700">Descriere task</label>
                        <textarea name="descriere_task" id="descriere_task" rows="4"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('descriere_task', $task->descriere_task) }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label for="nr_necesar_voluntari" class="block text-sm font-medium text-gray-700">Număr necesar voluntari</label>
                        <input type="number" name="nr_necesar_voluntari" id="nr_necesar_voluntari"
                               value="{{ old('nr_necesar_voluntari', $task->nr_necesar_voluntari) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" min="1" required>
                    </div>

                    <button type="submit"
                            class="bg-gray-900 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                        Salvează modificările
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>