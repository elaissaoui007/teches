<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        return view('tasks.index', ['tasks' => Task::latest('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Task::create($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
            'important' => ['boolean'],
        ]));

        return to_route('tasks.index');
    }

    public function togglePriority(Task $task): RedirectResponse
    {
        $task->update(['important' => ! $task->important]);

        return to_route('tasks.index');
    }

    public function updateDueDate(Request $request, Task $task): RedirectResponse
    {
        // Une valeur vide retire la date d'échéance.
        $task->update($request->validate(['due_date' => ['present', 'nullable', 'date_format:Y-m-d']]));

        return to_route('tasks.index');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $task->update(['done' => ! $task->done]);

        return to_route('tasks.index');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return to_route('tasks.index');
    }
}
