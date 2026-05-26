@props(['project'])

<div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow overflow-hidden">
    <a href="{{ route('projects.show', $project) }}" class="block p-6 hover:bg-gray-50 transition">
        <div class="flex justify-between items-start mb-4">
            <h3 class="text-xl font-bold text-gray-800 flex-1 break-words hover:text-blue-600 transition">
                {{ $project->title }}
            </h3>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="bg-blue-50 rounded-lg p-3">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Tareas Totales</p>
                <p class="text-2xl font-bold text-blue-600">{{ $project->tasks()->count() }}</p>
            </div>
            <div class="bg-green-50 rounded-lg p-3">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Completadas</p>
                <p class="text-2xl font-bold text-green-600">{{ $project->tasks()->where('status', 'completado')->count() }}</p>
            </div>
        </div>

        <p class="text-sm text-gray-600 mb-4">
            Creado el {{ $project->created_at->format('d/m/Y') }}
        </p>
    </a>

    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex gap-2">
        @can('update', $project)
            <a href="{{ route('projects.edit', $project) }}" 
               class="text-blue-600 hover:text-blue-800 text-sm font-medium transition flex-1">
                Editar
            </a>
        @endcan
        
        @can('delete', $project)
            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="flex-1"
                  onsubmit="return confirm('¿Estás seguro? Se eliminarán todas las tareas asociadas.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium transition w-full">
                    Eliminar
                </button>
            </form>
        @endcan
    </div>
</div>
