
@extends('layouts.app')

@section('title', 'New Task | TASKED')

@section('content')
<div class="form-card">
    <a href="{{ route('tasks.index') }}" class="back-link">
        &larr; Back to tasks
    </a>

    <h1>Create a task</h1>
    <p class="muted">Add the details below to organise your work.</p>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf

        <label for="title">Task title</label>
        <input id="title" name="title" type="text"
               value="{{ old('title') }}" maxlength="255" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  maxlength="5000">{{ old('description') }}</textarea>

        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach (['Pending', 'In Progress', 'Completed'] as $option)
                <option value="{{ $option }}"
                    @selected(old('status', 'Pending') === $option)>
                    {{ $option }}
                </option>
            @endforeach
        </select>

        <label for="due_date">Due date</label>
        <input id="due_date" name="due_date" type="date"
               value="{{ old('due_date') }}">

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Create task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
