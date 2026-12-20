<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes tâches</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 44rem; margin: 3rem auto; padding: 0 1rem; }
        ul { list-style: none; padding: 0; }
        li, .add { display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; }
        .important { color: #a15c00; font-size: .85rem; margin-left: .5rem; }
        .number { color: #666; margin-right: .25rem; }
        .late { color: #b00020; font-size: .85rem; margin-left: .5rem; }
        li { padding: .4rem 0; border-bottom: 1px solid #ddd; }
        .title { flex: 1; overflow-wrap: anywhere; }
        .done { text-decoration: line-through; color: #888; }
        input[name=title] { flex: 1; padding: .4rem; }
    </style>
</head>
<body>
    <h1>Mes tâches</h1>

    <form class="add" method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input name="title" value="{{ old('title') }}" placeholder="Nouvelle tâche" aria-label="Nouvelle tâche" required maxlength="255">
        <input type="date" name="due_date" value="{{ old('due_date') }}" aria-label="Date d'échéance">
        <select name="important" aria-label="Priorité">
            <option value="0">Normale</option>
            <option value="1" @selected(old('important') === '1')>Importante</option>
        </select>
        <button>Ajouter</button>
    </form>
    @if ($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
    @endif

    <ul>
        @forelse ($tasks as $task)
            <li>
                <span @class(['title', 'done' => $task->done])>
                    <span class="number">#{{ $task->id }}</span>
                    {{ $task->title }}
                    @if ($task->important)
                        <strong class="important">Importante</strong>
                    @endif
                    @if ($task->isOverdue())
                        <strong class="late">En retard</strong>
                    @endif
                </span>
                <form method="POST" action="{{ route('tasks.priority', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button>{{ $task->important ? 'Mettre normale' : 'Mettre importante' }}</button>
                </form>
                <form method="POST" action="{{ route('tasks.due-date', $task) }}">
                    @csrf
                    @method('PATCH')
                    <input type="date" name="due_date" value="{{ $task->due_date?->format('Y-m-d') }}" aria-label="Date d'échéance de {{ $task->title }}">
                    <button>Dater</button>
                </form>
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button>{{ $task->done ? 'Rouvrir' : 'Terminer' }}</button>
                </form>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                    @csrf
                    @method('DELETE')
                    <button>Supprimer</button>
                </form>
            </li>
        @empty
            <li>Aucune tâche pour le moment.</li>
        @endforelse
    </ul>
</body>
</html>
