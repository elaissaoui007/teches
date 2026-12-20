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
