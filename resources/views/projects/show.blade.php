@extends('layouts.app')
@section('content')
<div class="d-flex align-items-center mb-2 gap-3">
    <h2 class="mb-0">
        {{ $project->title }}
        <span class="badge bg-primary rounded-pill">{{ $tasks->count() }}</span>
    </h2>
    <form method="GET" class="flex-grow-1">
        <input type="text" name="search" class="form-control"
               placeholder="Type Task to Search..." value="{{ request('search') }}">
    </form>
    <div class="d-flex gap-2">
        <span class="badge bg-success py-2 px-3 fs-6">
            ✓ {{ $tasks->where('status','completed')->count() }} Completed
        </span>
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-primary">Edit</a>
    </div>
</div>
<p class="text-muted">{{ $project->description }}</p>

{{-- Add Task Form --}}
<div class="border rounded p-3 mb-4">
    <h5>New Task</h5>
    <form method="POST" action="{{ route('tasks.store', $project) }}">
        @csrf
        <div class="row">
            <div class="col-md-5">
                <label>Task Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter Task Title">
            </div>
            <div class="col-md-7">
                <label>Task Description</label>
                <textarea name="description" class="form-control" rows="2"
                          placeholder="Enter Task Description"></textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-teal mt-2">Save Task</button>
    </form>
</div>

{{-- Tasks List --}}
@foreach($tasks as $task)
<div class="border rounded p-3 mb-2 d-flex justify-content-between align-items-start">
    <div>
        <p class="mb-0 fw-bold {{ $task->status === 'completed' ? 'task-completed' : '' }}">
            {{ $task->title }}
        </p>
        <small class="text-muted">{{ $task->description }}</small>
    </div>
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('tasks.toggle', $task) }}">
            @csrf @method('PATCH')
            <button class="btn btn-sm {{ $task->status === 'completed' ? 'btn-warning' : 'btn-success' }}">
                {{ $task->status === 'completed' ? 'Mark as Pending' : '✓ Complete' }}
            </button>
        </form>
        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
        </form>
    </div>
</div>
@endforeach
@endsection