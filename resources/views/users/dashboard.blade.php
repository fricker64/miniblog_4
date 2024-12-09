@extends('layouts.app')

@section('content')
    <div class="container mx-auto my-5 px-4">
        <h1 class="text-3xl font-semibold mb-4">{{ $user->name }}'s Dashboard</h1>

        <hr class="my-6">

        <!-- User's Posts Section -->
        <h2 class="text-2xl font-semibold mb-4">Posts by {{ $user->name }}</h2>
        @foreach($posts as $post)
            <div class="post bg-white p-4 border rounded-lg shadow-sm mb-4 flex items-center justify-between">
                <div class="w-3/4">
                    <h3 class="text-xl font-bold mb-2">{{ $post->title }}</h3>
                    <p class="text-gray-700">{{ $post->body }}</p>
                    <p class="text-sm text-gray-500 mt-2">
                        Created at: {{ $post->created_at->toFormattedDateString() }} 
                    </p>
                </div>

                @if($post->photo_path)
                    <div class="w-1/4 ml-4">
                        <img src="{{ asset('storage/' . $post->photo_path) }}" alt="Post Image" class="w-full h-64 object-cover rounded-lg shadow-sm">
                    </div>
                @endif
            </div>
        @endforeach

        <hr class="my-6">

        <!-- User's Comments Section -->
        <h2 class="text-2xl font-semibold mb-4">Comments by {{ $user->name }}</h2>
        @foreach($comments as $comment)
            <div class="comment bg-white p-4 border rounded-lg shadow-sm mb-4">
                <p class="text-gray-700">{{ $comment->body }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    On: <a href="{{ route('posts.show', $comment->post->id) }}" class="text-blue-600 hover:underline">{{ $comment->post->title }}</a>
                    | Posted on: {{ $comment->created_at->toFormattedDateString() }}
                </p>
            </div>
        @endforeach

        <hr class="my-6">

        <!-- User's Liked Posts Section -->
        <h2 class="text-2xl font-semibold mb-4">Liked Posts by {{ $user->name }}</h2>
        @foreach($likedPosts as $post)
            <div class="liked-post bg-white p-4 border rounded-lg shadow-sm mb-4">
                <h3 class="text-xl font-bold mb-2">{{ $post->title }}</h3>
                <p class="text-gray-700">{{ $post->body }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    Liked on: 
                    @php
                        $like = $post->likes()->where('user_id', $user->id)->first();
                    @endphp
                    @if($like)
                        {{ $like->created_at->toFormattedDateString() }}
                    @else
                        Not liked yet
                    @endif
                </p>
            </div>
        @endforeach

        <!-- User's Liked Comments Section -->
        <h2 class="text-2xl font-semibold mb-4">Liked Comments by {{ $user->name }}</h2>
        @foreach($likedComments as $comment)
            <div class="liked-comment bg-white p-4 border rounded-lg shadow-sm mb-4">
                <p class="text-gray-700">{{ $comment->body }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    On: <a href="{{ route('posts.show', $comment->post->id) }}" class="text-blue-600 hover:underline">{{ $comment->post->title }}</a>
                    | Liked on: 
                    @php
                        $like = $comment->likes()->where('user_id', auth()->user()->id)->first();
                    @endphp
                    @if($like)
                        {{ $like->created_at->toFormattedDateString() }}
                    @else
                        Not liked yet
                    @endif
                    | <a href="{{ route('comments.show', $comment->id) }}" class="text-blue-600 hover:underline">View Comment</a>
                </p>
            </div>
        @endforeach

    </div>
@endsection
