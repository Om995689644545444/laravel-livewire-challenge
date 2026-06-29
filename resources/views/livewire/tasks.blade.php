<?php

use App\Models\Task;
use Livewire\Volt\Component;

new class extends Component {
    public string $title = '';

    public function addTask(): void
    {
        $validated = $this->validate([
            'title' => 'required|string|max:255',
        ]);

        Task::create($validated);

        $this->reset('title');
    }

    public function toggle(int $id): void
    {
        $task = Task::findOrFail($id);

        $task->update([
            'completed' => ! $task->completed,
        ]);
    }

    public function with(): array
    {
        return [
            'tasks' => Task::latest()->get(),
        ];
    }
}; ?>

<div class="card">
    <header class="card__header">
        <h1 class="card__title">Tasks</h1>
        <p class="card__subtitle">Add a task, then check it off when it's done.</p>
    </header>

    <div class="card__body">
        <form class="form" wire:submit="addTask">
            <input
                type="text"
                class="form__input"
                wire:model="title"
                placeholder="What needs to be done?"
                autofocus
            >
            <button type="submit" class="form__button">Add Task</button>
        </form>

        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <ul class="list">
            @forelse ($tasks as $task)
                <li class="task {{ $task->completed ? 'task--done' : '' }}" wire:key="{{ $task->id }}">
                    <input
                        type="checkbox"
                        class="task__checkbox"
                        wire:click="toggle({{ $task->id }})"
                        @checked($task->completed)
                    >
                    <span class="task__title">{{ $task->title }}</span>
                </li>
            @empty
                <li class="list__empty">No tasks yet — add your first one above.</li>
            @endforelse
        </ul>
    </div>

    @if ($tasks->isNotEmpty())
        <footer class="card__footer">
            <span>{{ $tasks->count() }} {{ Str::plural('task', $tasks->count()) }}</span>
            <span class="badge">{{ $tasks->where('completed', true)->count() }} completed</span>
        </footer>
    @endif
</div>
