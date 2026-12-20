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
        Task::create($request->validate(['title' => ['required', 'string', 'max:255']]));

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
