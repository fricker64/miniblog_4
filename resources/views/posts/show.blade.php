@extends('layouts.app')

@section('content')
<div class="container mx-auto my-5 px-4">
    <!-- Post Details -->
    <div class="bg-white p-6 rounded-lg shadow-lg mb-5">
        <h1 class="text-2xl font-bold mb-4">{{ $post->title }}</h1>
        <p class="text-gray-700 mb-4">{{ $post->body }}</p>

        <!-- Display the photo if it exists -->
        @if($post->photo_path)
            <img src="{{ asset('storage/' . $post->photo_path) }}" alt="Post Image" class="w-96 h-64 object-cover mb-4 rounded-lg shadow-sm">
        @endif


        <p class="text-sm text-gray-500">
            By: <a href="{{ route('profile.show', $post->user->id) }}" class="text-blue-600 hover:underline">{{ $post->user->name }}</a>
            | Posted in: <a href="{{ route('forums.show', ['forum' => $post->forum_id]) }}" class="text-blue-600 hover:underline">{{ $post->forum->name }}</a>
        </p>
        <p class="text-sm text-gray-500">Posted on: {{ $post->created_at->format('d M, Y') }}</p>
    </div>

    <!-- Like Button -->
    <div class="mb-4">
        <p class="text-lg font-semibold">{{ $post->likes()->count() }} Likes</p>
        <form action="{{ route('posts.like', $post->id) }}" method="POST">
            @csrf
            @auth
                @if(auth()->user()->hasLiked($post))
                    <button type="submit" class="bg-gray-300 text-gray-700 py-2 px-4 rounded-lg w-full mt-2" disabled>Liked - Thanks for showing support!</button>
                @else
                    <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg w-full mt-2 hover:bg-blue-700">Like</button>
                @endif
                @if(session('success'))
                    <div class="alert alert-success text-green-600 mt-3">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger text-red-600 mt-3">{{ session('error') }}</div>
                @endif
            @endauth
        </form>
    </div>

    <!-- Comments Section -->
    <div class="comments-section mt-5">
        <h3 class="text-xl font-semibold mb-4">Comments ({{ $post->comments->count() }})</h3>

        <!-- List of Comments -->
        @if($post->comments->isNotEmpty())
            @foreach($post->comments as $comment)
                <div class="comment bg-white p-4 border rounded-lg shadow-sm my-4">
                    <p class="text-gray-700">{{ $comment->body }}</p>
                    <p class="text-sm text-gray-500">By: <a href="{{ route('profile.show', $comment->user->id) }}" class="text-blue-600 hover:underline">{{ $comment->user->name }}</a></p>
                    <p class="text-xs text-gray-400"><small>Posted on: {{ $comment->created_at->format('d M, Y H:i') }}</small></p>

                    @if(auth()->id() == $comment->user_id)
                        <a href="{{ route('comments.edit', $comment->id) }}" class="text-blue-600 hover:underline">Edit</a>
                    @endif
                </div>
            @endforeach
        @else
            <p>No comments yet.</p>
        @endif
    </div>

    <!-- Add Comment Form -->
    <div class="add-comment mt-5 bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-xl font-semibold mb-4">Add a Comment</h3>
        <form action="{{ route('comments.store', $post->id) }}" method="POST">
            @csrf
            <div class="form-group mb-4">
                <label for="body" class="block text-sm font-medium text-gray-700">Comment:</label>
                <textarea name="body" id="body" class="form-control mt-2 p-2 w-full border border-gray-300 rounded-lg" rows="4" required></textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg w-full hover:bg-blue-700">Post Comment</button>
        </form>
    </div>
</div>
@endsection
