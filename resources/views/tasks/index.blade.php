<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Todas mis Tareas') }}
            </h2>
            <a href="{{ route('tasks.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                + Nueva Tarea
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if($tasks->count() > 0)
                <div class="space-y-4">
                    @foreach($tasks as $task)
                        <x-task-card :task="$task" :showProject="true" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $tasks->links() }}
                </div>
            @else
                <x-empty-state 
                    message="No tienes tareas aún"
                    icon="tasks"
                    action="Crear Tarea"
                    :actionUrl="route('tasks.create')">
                    Crea tu primera tarea desde un proyecto
                </x-empty-state>
            @endif
        </div>
    </div>
</x-app-layout>
