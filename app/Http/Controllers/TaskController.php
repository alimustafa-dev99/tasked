<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $tasks = $request->user()->tasks()
            ->when(
                in_array($status, ['Pending', 'In Progress', 'Completed'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->get();

        $counts = [
            'total' => $request->user()->tasks()->count(),
            'pending' => $request->user()->tasks()
                ->where('status', 'Pending')->count(),
            'in_progress' => $request->user()->tasks()
                ->where('status', 'In Progress')->count(),
            'completed' => $request->user()->tasks()
                ->where('status', 'Completed')->count(),
        ];

        return view('tasks.index', compact('tasks', 'counts', 'status'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => [
                'required',
                Rule::in(['Pending', 'In Progress', 'Completed']),
            ],
            'due_date' => 'nullable|date',
        ]);

        $request->user()->tasks()->create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function edit(Request $request, Task $task)
    {
        $task = $request->user()->tasks()->findOrFail($task->id);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $task = $request->user()->tasks()->findOrFail($task->id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => [
                'required',
                Rule::in(['Pending', 'In Progress', 'Completed']),
            ],
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Request $request, Task $task)
    {
        $task = $request->user()->tasks()->findOrFail($task->id);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
