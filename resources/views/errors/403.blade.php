<x-guest-layout>
    <div class="min-h-[60vh] flex items-center justify-center">
        <div class="text-center max-w-md">
            <h1 class="text-6xl font-bold text-gray-300">403</h1>
            <h2 class="text-2xl font-semibold text-gray-800 mt-2">Acceso no autorizado</h2>
            <p class="text-gray-500 mt-2">No tienes permisos para realizar esta accion o ver este contenido.</p>
            <a href="{{ route('dashboard') }}" class="inline-block mt-6 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Volver al panel
            </a>
        </div>
    </div>
</x-guest-layout>
 
