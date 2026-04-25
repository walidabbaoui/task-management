@extends('layouts.app')
@section('content')
<div class="d-flex align-items-center mb-4 gap-3">
    <h2 class="mb-0">
        Project List
        <span class="badge bg-primary rounded-pill">{{ $projects->count() }}</span>
    </h2>
    <form method="GET" class="flex-grow-1">
        <input type="text" name="search" class="form-control" 
               placeholder="Type Projects to Search..." value="{{ request('search') }}">
    </form>
    <a href="{{ route('projects.create') }}" class="btn btn-primary text-nowrap">+ Create New</a>
</div>

@foreach($projects as $project)
<div class="border rounded p-3 mb-3">
    <h5>
        {{ $project->title }}
        <span class="badge bg-primary rounded-pill">{{ $project->tasks_count }}</span>
    </h5>
    <p class="text-muted mb-2">{{ $project->description }}</p>
    <a href="{{ route('projects.show', $project) }}" class="btn btn-primary btn-sm">View & Edit</a>
    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="d-inline">
        @csrf @method('DELETE')
        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this project?')">Delete</button>
    </form>
</div>
@endforeach
@endsection