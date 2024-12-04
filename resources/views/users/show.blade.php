@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="bg-dark user-details">
    <div class="text-center">
        <h2>{{ $user->name }}</h2>
        <p>User Details</p>
    </div>

    <div class="container mx-auto mt-6 p-6 rounded-lg">
        <ul>
            <li>
                <strong>Email:</strong> <span>{{ $user->email }}</span>
            </li>
            <li>
                <strong>Posts:</strong> <span>{{ $user->posts_count }}</span>
            </li>
            <li>
                <strong>Likes:</strong> <span>{{ $user->likes_count }}</span>
            </li>
        </ul>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('users.index') }}" class="btn">
            Back to Users
        </a>
    </div>
</div>
@endsection
