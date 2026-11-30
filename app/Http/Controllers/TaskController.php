<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;


class TaskController extends Controller
{
    /**
     * Display all tasks belonging to the authenticated user.
     */
    public function index(Request $request): Response
    {
        $tasks = $request->user()
            ->tasks()
            ->latest()
            ->paginate(10);

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
        ]);
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(): Response
    {
        return Inertia::render('Tasks/Create');
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $request->user()->tasks()->create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display a specific task.
     */
    public function show(Request $request, Task $task): Response
    {
        $task = $request->user()
            ->tasks()
            ->findOrFail($task->id);

        return Inertia::render('Tasks/Show', [
            'task' => $task,
        ]);
    }

    /**
     * Show the form for editing a task.
     */
    public function edit(Request $request, Task $task): Response
    {
        $task = $request->user()
            ->tasks()
            ->findOrFail($task->id);

        return Inertia::render('Tasks/Edit', [
            'task' => $task,
        ]);
    }

    /**
     * Update an existing task.
     */
    public function update(
        Request $request,
        Task $task
    ): RedirectResponse {
        $task = $request->user()
            ->tasks()
            ->findOrFail($task->id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Delete a task.
     */
    public function destroy(
        Request $request,
        Task $task
    ): RedirectResponse {
        $task = $request->user()
            ->tasks()
            ->findOrFail($task->id);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
