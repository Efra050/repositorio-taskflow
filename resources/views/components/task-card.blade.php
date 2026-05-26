@props(['task', 'showProject' => false])

<div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 border-l-4" 
     :class="$task->status === 'completado' ? 'border-green-500' : ($task->status === 'en_progreso' ? 'border-yellow-500' : 'border-gray-300')">
    
    <div class="flex justify-between items-start mb-3">
        <div class="flex-1">
            <h3 class="text-lg font-semibold text-gray-800 break-words">{{ $task->title }}</h3>
            @if($showProject && $task->project)
                <p class="text-sm text-gray-500 mt-1">
                    <a href="{{ route('projects.show', $task->project) }}" class="text-blue-600 hover:underline">
                        {{ $task->project->title }}
                    </a>
                </p>
            @endif
        </div>
        <div class="ml-2">
            <x-status-badge :status="$task->status" />
        </div>
    </div>

    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
        <div class="text-xs text-gray-400">
            {{ $task->created_at->format('d/m/Y') }}
        </div>
        
        <div class="flex gap-2">
            @can('update', $task)
                <a href="{{ route('tasks.edit', $task) }}" 
                   class="text-blue-600 hover:text-blue-800 text-sm font-medium transition">
                    Editar
                </a>
            @endcan
            
            @can('delete', $task)
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline"
                      onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta tarea?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium transition">
                        Eliminar
                    </button>
                </form>
            @endcan
        </div>
    </div>
</div>
