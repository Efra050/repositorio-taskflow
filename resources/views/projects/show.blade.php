<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $project->title }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Creado el {{ $project->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
            <div class="flex gap-2">
                @can('update', $project)
                    <a href="{{ route('projects.edit', $project) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg transition">
                        Editar
                    </a>
                @endcan
                <a href="{{ route('tasks.create') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                    + Nueva Tarea
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Estadísticas -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-gray-500 text-sm">Total Tareas</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $tasks->total() }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-gray-500 text-sm">Completadas</p>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $project->tasks()->where('status', 'completado')->count() }}
                    </p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-gray-500 text-sm">En Progreso</p>
                    <p class="text-3xl font-bold text-yellow-600">
                        {{ $project->tasks()->where('status', 'en_progreso')->count() }}
                    </p>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <p class="text-gray-500 text-sm">Pendientes</p>
                    <p class="text-3xl font-bold text-gray-600">
                        {{ $project->tasks()->where('status', 'pendiente')->count() }}
                    </p>
                </div>
            </div>

            <!-- Tareas -->
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tareas</h3>
            
            @if($tasks->count() > 0)
                <div class="space-y-4">
                    @foreach($tasks as $task)
                        <x-task-card :task="$task" :showProject="false" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $tasks->links() }}
                </div>
            @else
                <x-empty-state 
                    message="No hay tareas en este proyecto"
                    icon="tasks"
                    action="Crear Tarea"
                    :actionUrl="route('tasks.create')">
                    Crea la primera tarea para este proyecto
                </x-empty-state>
            @endif
        </div>
    </div>
</x-app-layout>
