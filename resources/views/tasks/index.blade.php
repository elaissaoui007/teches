<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes tâches</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 32rem; margin: 3rem auto; padding: 0 1rem; }
        ul { list-style: none; padding: 0; }
        li, .add { display: flex; gap: .5rem; align-items: center; }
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
        <button>Ajouter</button>
    </form>
    @error('title')
        <p role="alert">{{ $message }}</p>
    @enderror

    <ul>
        @forelse ($tasks as $task)
            <li>
                <span @class(['title', 'done' => $task->done])>{{ $task->title }}</span>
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
