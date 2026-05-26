<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TaskController extends Controller
{
    /**
     * Display a listing of all tasks.
     */
    public function index(): View
    {
        $tasks = Task::with('project')
                    ->whereHas('project', function ($query) {
                        $query->where('user_id', auth()->id());
                    })
                    ->paginate(20);
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(): View
    {
        $projects = auth()->user()->projects()->get();
        return view('tasks.create', compact('projects'));
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|string|in:pendiente,en_progreso,completado',
            'project_id' => 'required|exists:projects,id',
        ]);

        // Verify that the project belongs to the authenticated user
        $project = Project::findOrFail($validated['project_id']);
        if ($project->user_id !== auth()->id()) {
            abort(403, 'No autorizado para agregar tareas a este proyecto.');
        }

        Task::create($validated);

        return redirect()->route('projects.show', $project)
                        ->with('success', 'Tarea creada exitosamente.');
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task): View
    {
        $this->authorize('view', $task);
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task): View
    {
        $this->authorize('update', $task);
        $projects = auth()->user()->projects()->get();
        return view('tasks.edit', compact('task', 'projects'));
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|string|in:pendiente,en_progreso,completado',
            'project_id' => 'required|exists:projects,id',
        ]);

        // Verify that the project belongs to the authenticated user
        $project = Project::findOrFail($validated['project_id']);
        if ($project->user_id !== auth()->id()) {
            abort(403, 'No autorizado para agregar tareas a este proyecto.');
        }

        $task->update($validated);

        return redirect()->route('projects.show', $task->project)
                        ->with('success', 'Tarea actualizada exitosamente.');
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);
        
        $project = $task->project;
        $task->delete();

        return redirect()->route('projects.show', $project)
                        ->with('success', 'Tarea eliminada exitosamente.');
    }

    /**
     * Update the status of a task.
     */
    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'status' => 'required|string|in:pendiente,en_progreso,completado',
        ]);

        $task->update($validated);

        return back()->with('success', 'Estado de la tarea actualizado exitosamente.');
    }
}
