@extends('layouts.app')

@section('content')
<h4>Edit Task</h4>
<form action="{{ route('tasks.update', $task) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ $task->description }}</textarea>
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="is_done" value="1" class="form-check-input" {{ $task->is_done ? 'checked' : '' }}>
        <label class="form-check-label">Mark as Done</label>
    </div>
    <button class="btn btn-success">Update Task</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
