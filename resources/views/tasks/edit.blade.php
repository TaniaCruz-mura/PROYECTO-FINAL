<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar tarea</h2>
    </x-slot>
 
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('projects.tasks.update', [$project, $task]) }}" class="bg-white shadow rounded p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700">Titulo</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Descripcion</label>
                <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded shadow-sm">{{ old('description', $task->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Prioridad</label>
                <select name="priority" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                    <option value="baja" @selected($task->priority === 'baja')>Baja</option>
                    <option value="media" @selected($task->priority === 'media')>Media</option>
                    <option value="alta" @selected($task->priority === 'alta')>Alta</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Fecha limite</label>
                <input type="date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Guardar cambios</button>
        </form>
        @can('delete', $task)
            <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST" class="mt-4"
                  onsubmit="return confirm('Eliminar tarea?')">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:underline text-sm">Eliminar tarea</button>
            </form>
        @endcan
    </div>
</x-app-layout>
 
