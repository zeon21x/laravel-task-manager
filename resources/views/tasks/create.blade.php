@extends('layouts.app')

@section('content')
    <h3>Add New Task</h3>
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <button class="btn btn-success">Save Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection
