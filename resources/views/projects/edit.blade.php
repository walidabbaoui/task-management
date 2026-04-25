@extends('layouts.app')
@section('content')
<h2 class="mb-4">Edit Project</h2>
<div class="col-md-6">
    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Project Title</label>
            <input type="text" name="title" class="form-control" value="{{ $project->title }}">
            @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $project->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-teal">Update Project</button>
        <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection