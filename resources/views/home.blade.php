@extends('layouts.app')
@section('content')
<div class="mt-5">
    <h2>Welcome to Home Page</h2>
    <p class="text-muted">Login to your account and enjoy storing and assigning your projects...</p>
    <a href="{{ route('signin') }}" class="btn btn-teal">Sign In Now</a>
    <p class="mt-3">If there is no account, Please Register:</p>
    <a href="{{ route('signup') }}" class="btn btn-secondary">Sign Up</a>
</div>
@endsection