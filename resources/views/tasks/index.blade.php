@extends('layouts.app')

@section('content')
    <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">+ Add Task</a>

    <div class="list-group">
        @forelse ($tasks as $task)
            <div class="list-group-item d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="mb-1 {{ $task->is_completed ? 'text-decoration-line-through text-muted' : '' }}">
                        {{ $task->title }}
                    </h5>
                    <p class="mb-1 text-muted">{{ $task->description }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this task?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-muted">No tasks yet. Add one above.</p>
        @endforelse
    </div>
@endsection
