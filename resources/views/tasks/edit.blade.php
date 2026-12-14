
@extends('layouts.app')

@section('title', 'Edit Task | TASKED')

@section('content')
<div class="form-card">
    <a href="{{ route('tasks.index') }}" class="back-link">
        &larr; Back to tasks
    </a>

    <h1>Edit task</h1>
    <p class="muted">Update the details or change the task status.</p>

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')

        <label for="title">Task title</label>
        <input id="title" name="title" type="text"
               value="{{ old('title', $task->title) }}"
               maxlength="255" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  maxlength="5000">{{ old('description', $task->description) }}</textarea>

        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach (['Pending', 'In Progress', 'Completed'] as $option)
                <option value="{{ $option }}"
                    @selected(old('status', $task->status) === $option)>
                    {{ $option }}
                </option>
            @endforeach
        </select>

        <label for="due_date">Due date</label>
        <input id="due_date" name="due_date" type="date"
               value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Save changes</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
