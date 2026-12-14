
@extends('layouts.app')

@section('title', 'My Tasks | TASKED')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">YOUR WORKSPACE</p>
        <h1>My tasks</h1>
        <p class="muted">Keep track of what needs to get done.</p>
    </div>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary add-button">
        + New task
    </a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <span>Total tasks</span>
        <strong>{{ $counts['total'] }}</strong>
    </div>
    <div class="stat-card">
        <span>Pending</span>
        <strong>{{ $counts['pending'] }}</strong>
    </div>
    <div class="stat-card">
        <span>In progress</span>
        <strong>{{ $counts['in_progress'] }}</strong>
    </div>
    <div class="stat-card">
        <span>Completed</span>
        <strong>{{ $counts['completed'] }}</strong>
    </div>
</div>

<div class="task-panel">
    <div class="panel-heading">
        <h2>All tasks</h2>

        <form method="GET" action="{{ route('tasks.index') }}" class="filter-form">
            <label for="status">Filter:</label>
            <select id="status" name="status" onchange="this.form.submit()">
                <option value="">All tasks</option>
                @foreach (['Pending', 'In Progress', 'Completed'] as $option)
                    <option value="{{ $option }}"
                        @selected($status === $option)>
                        {{ $option }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @forelse ($tasks as $task)
        <article class="task-item">
            <div class="task-details">
                <h3>{{ $task->title }}</h3>

                <p class="task-description">
                    {{ $task->description ?: 'No description provided.' }}
                </p>

                <div class="task-meta">
                    <span class="status status-{{ strtolower(str_replace(' ', '-', $task->status)) }}">
                        {{ $task->status }}
                    </span>

                    <span>
                        Due:
                        {{ $task->due_date ? $task->due_date->format('d M Y') : 'No deadline' }}
                    </span>
                </div>
            </div>

            <div class="task-actions">
                <a class="btn btn-outline"
                   href="{{ route('tasks.edit', $task) }}">Edit</a>

                <form method="POST"
                      action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('Delete this task permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </article>
    @empty
        <div class="empty-state">
            <h3>No tasks found</h3>
            <p>You can create a task or change the current filter.</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                Create your first task
            </a>
        </div>
    @endforelse
</div>
@endsection
