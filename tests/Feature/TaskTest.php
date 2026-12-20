<?php

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists tasks', function () {
    $task = Task::factory()->create();

    $this->get('/')->assertOk()->assertSee($task->title);
});

it('adds a task', function () {
    $this->post('/tasks', ['title' => 'Acheter du pain'])->assertRedirect('/');

    $this->assertDatabaseHas('tasks', ['title' => 'Acheter du pain', 'done' => false]);
});

it('rejects an empty title', function () {
    $this->post('/tasks', ['title' => ''])->assertSessionHasErrors('title');

    expect(Task::count())->toBe(0);
});

it('toggles a task', function () {
    $task = Task::factory()->create();

    $this->patch("/tasks/{$task->id}")->assertRedirect('/');
    expect($task->refresh()->done)->toBeTrue();

    $this->patch("/tasks/{$task->id}");
    expect($task->refresh()->done)->toBeFalse();
});

it('deletes a task', function () {
    $task = Task::factory()->create();

    $this->delete("/tasks/{$task->id}")->assertRedirect('/');

    $this->assertModelMissing($task);
});

it('saves a due date', function () {
    $this->post('/tasks', ['title' => 'Payer le loyer', 'due_date' => '2030-01-15'])->assertRedirect('/');

    expect(Task::sole()->due_date->format('Y-m-d'))->toBe('2030-01-15');
});

it('changes and removes a due date', function () {
    $task = Task::factory()->create();

    $this->patch("/tasks/{$task->id}/due-date", ['due_date' => '2030-02-01'])->assertRedirect('/');
    expect($task->refresh()->due_date->format('Y-m-d'))->toBe('2030-02-01');

    $this->patch("/tasks/{$task->id}/due-date", ['due_date' => '']);
    expect($task->refresh()->due_date)->toBeNull();
});

it('rejects an invalid due date', function () {
    $this->post('/tasks', ['title' => 'Test', 'due_date' => 'demain'])->assertSessionHasErrors('due_date');

    expect(Task::count())->toBe(0);
});

it('marks only unfinished past tasks as overdue', function () {
    $late = Task::factory()->make(['due_date' => today()->subDay()]);
    $today = Task::factory()->make(['due_date' => today()]);
    $done = Task::factory()->make(['due_date' => today()->subDay(), 'done' => true]);

    expect($late->isOverdue())->toBeTrue()
        ->and($today->isOverdue())->toBeFalse()
        ->and($done->isOverdue())->toBeFalse();
});
