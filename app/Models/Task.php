<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $fillable = ['title', 'done', 'due_date', 'important'];

    protected $casts = ['done' => 'boolean', 'due_date' => 'date', 'important' => 'boolean'];

    public function isOverdue(): bool
    {
        return ! $this->done && $this->due_date !== null && $this->due_date->lt(today());
    }
}
