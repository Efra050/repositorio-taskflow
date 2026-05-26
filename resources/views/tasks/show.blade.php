<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $task->title }}
            </h2>
            <div class="flex gap-2">
                <x-status-badge :status="$task->status" />
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Información de la Tarea</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Proyecto</p>
                                <p class="text-base font-medium text-gray-800">
                                    <a href="{{ route('projects.show', $task->project) }}" class="text-blue-600 hover:underline">
                                        {{ $task->project->title }}
                                    </a>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Estado</p>
                                <p class="text-base font-medium">
                                    <x-status-badge :status="$task->status" />
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Creado</p>
                                <p class="text-base font-medium text-gray-800">
                                    {{ $task->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Actualizado</p>
                                <p class="text-base font-medium text-gray-800">
                                    {{ $task->updated_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6 flex gap-2">
                        @can('update', $task)
                            <a href="{{ route('tasks.edit', $task) }}" 
                               class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded-lg transition">
                                Editar
                            </a>
                        @endcan
                        <a href="{{ route('projects.show', $task->project) }}" 
                           class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded-lg transition">
                            Volver al Proyecto
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
