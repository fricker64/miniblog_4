@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="bg-dark">
    <h1 class="text-center text-3xl text-white">Create User</h1>
    <form action="{{ route('users.store') }}" method="POST" class="form-container">
        @csrf
        <div>
            <label for="name" class="text-white">Name:</label>
            <input type="text" id="name" name="name" class="form-input" required>
        </div>
        <div>
            <label for="password" class="text-white">Password:</label>
            <input type="password" id="password" name="password" class="form-input" required>
        </div>
        <div>
            <label for="email" class="text-white">E-mail:</label>
            <input type="email" id="email" name="email" class="form-input" required>
        </div>
        <div>
            <label for="dob" class="text-white">Date of Birth:</label>
            <input type="date" id="dob" name="dob" class="form-input" required>
        </div>
        <div>
            <label for="role" class="text-white">Role:</label>
            <select id="role" name="role" class="form-input">
                <option value="admin">Admin</option>
                <option value="owner">Owner</option>
                <option value="user" selected>User</option>
                <option value="guest">Guest</option>
            </select>
        </div>
        <button type="submit" class="btn">Submit</button>
        <a href="{{ route('users.index') }}" class="link">Cancel</a>
    </form>
</div>
@endsection
