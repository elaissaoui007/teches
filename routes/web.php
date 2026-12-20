<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::patch('/tasks/{task}', [TaskController::class, 'toggle'])->name('tasks.toggle');
Route::patch('/tasks/{task}/due-date', [TaskController::class, 'updateDueDate'])->name('tasks.due-date');
Route::patch('/tasks/{task}/priority', [TaskController::class, 'togglePriority'])->name('tasks.priority');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
