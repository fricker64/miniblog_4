@extends('layouts.app')

@section('title', 'Homepage')

@section('content')
    <!-- Apply the dark background to the general section -->
    <div class="bg-dark">
        <div class="max-w-5xl mx-auto py-8">
            <h1 class="text-5xl">Welcome to the Homepage!</h1>
            
            <!-- Apply the dark list class -->
            <ul class="py-4 list-dark">
                @foreach($forums as $forum)
                    <div>
                        <a href="{{ route('forum.posts.index', $forum->id) }}">{{ $forum->name }}</a>
                    </div>
                @endforeach
            </ul>
            
            <a href="{{ route('users.create') }}" class="btn mt-6">Create Forum</a>
            {{ $forums->links() }}
        </div>
    </div>
@endsection
