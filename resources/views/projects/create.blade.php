@extends('layouts.app')
@section('content')
<h2 class="mb-4">Create New Project</h2>
<div class="col-md-6">
    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <div class="mb-3">
            <label>Project Title</label>
            <input type="text" name="title" class="form-control" 
                   placeholder="Enter Project Title" value="{{ old('title') }}">
            @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3" 
                      placeholder="Enter Description">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn btn-teal">Save Project</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection