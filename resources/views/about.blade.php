@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="text-center mb-4">About Task Management System</h1>

    <p class="lead text-center">
        This application helps users manage their projects and tasks efficiently.
    </p>

    <div class="card mt-4 p-4 shadow">
        <h3>Features</h3>
        <ul>
            <li>Create and manage projects</li>
            <li>Add, edit, and delete tasks</li>
            <li>Mark tasks as completed</li>
            <li>Search for projects and tasks</li>
            <li>User authentication system</li>
        </ul>
    </div>

    <div class="card mt-4 p-4 shadow">
        <h3>Technologies Used</h3>
        <ul>
            <li>Laravel</li>
            <li>MySQL</li>
            <li>Bootstrap</li>
            <li>PHP / HTML / CSS / JavaScript</li>
        </ul>
    </div>
</div>
@endsection