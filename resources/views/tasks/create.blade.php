<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nueva tarea -- {{ $project->name }}</h2>
    </x-slot>
 
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('projects.tasks.store', $project) }}" class="bg-white shadow rounded p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Titulo</label>
                <input type="text" name="title" value="{{ old('title') }}" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Descripcion</label>
                <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded shadow-sm">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Estado</label>
                    <select name="status" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                        <option value="pendiente">Pendiente</option>
                        <option value="en_progreso">En progreso</option>
                        <option value="completada">Completada</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Prioridad</label>
                    <select name="priority" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
                        <option value="baja">Baja</option>
                        <option value="media" selected>Media</option>
                        <option value="alta">Alta</option>
                    </select>
                    @error('priority') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Fecha limite</label>
                <input type="date" name="due_date" value="{{ old('due_date') }}" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Asignar a (ID de usuario)</label>
                <input type="number" name="assignee_id" value="{{ old('assignee_id') }}" class="mt-1 block w-full border-gray-300 rounded shadow-sm">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Crear tarea</button>
        </form>
    </div>
</x-app-layout>
 
