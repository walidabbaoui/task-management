@extends('layouts.app')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <h2 class="mb-4">Sign Up</h2>
        <form method="POST" action="{{ route('signup') }}">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           placeholder="Enter Your Name" value="{{ old('name') }}">
                    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           placeholder="Enter Email Address" value="{{ old('email') }}">
                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter Password">
                    @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Enter Password">
                </div>
            </div>
            <button type="submit" class="btn btn-teal">Sign Up</button>
        </form>
    </div>
</div>
@endsection