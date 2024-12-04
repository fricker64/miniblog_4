@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <!-- Apply the dark background to the general section -->
    <div class="bg-dark">
        <div class="max-w-5xl mx-auto py-8">
            <h1 class="text-5xl">Users List</h1>
            
            <!-- Apply the dark list class -->
            <ul class="py-4 list-dark">
                @foreach ($users as $index => $user)
                    <li class="py-1">
                        <a href="{{ route('users.show', ['id' => $user->id]) }}" class="link">{{ $user->name }}</a>
                    </li>
                @endforeach
            </ul>
            
            <a href="{{ route('users.create') }}" class="btn mt-6">Create User</a>
            {{ $users->links() }}
        </div>
    </div>
@endsection
