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
            By: <a href="{{ route('user.dashboard', $post->user->id) }}" class="text-blue-600 hover:underline">{{ $post->user->name }}</a>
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
                @if(auth()->user()->hasLikedPosts($post))
                    <button type="submit" class="bg-gray-300 text-gray-700 py-2 px-4 rounded-lg w-full mt-2" disabled>Liked - Thanks for showing support!</button>
                @else
                    <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg w-full mt-2 hover:bg-blue-700">Like</button>
                @endif
            @endauth
        </form>
    </div>

    <!-- Comments Section -->
    <div class="comments-section mt-5">
        <h3 class="text-xl font-semibold mb-4">Comments ({{ $post->comments->count() }})</h3>

        @foreach($post->comments as $comment)
            <!-- Comment Section -->
            <div id="comment-{{ $comment->id }}" class="comment bg-white p-4 border rounded-lg shadow-sm my-4">
                <!-- Comment Information -->
                <p class="text-sm text-gray-500">By: <a href="{{ route('user.dashboard', $comment->user->id) }}" class="text-blue-600 hover:underline">{{ $comment->user->name }}</a></p>
                <p class="text-xs text-gray-400"><small>Posted on: {{ $comment->created_at->format('d M, Y H:i') }}</small></p>

                <!-- Comment Body (This will be updated via AJAX) -->
                <p id="comment-body-{{ $comment->id }}" class="text-gray-700 comment-body">{{ $comment->body }}</p>

                <!-- Edit Button (Triggers Modal) -->
                @if(auth()->id() == $comment->user_id)
                    <button class="edit-comment-btn text-blue-600 hover:underline" data-id="{{ $comment->id }}">Edit</button>
                    <!-- Delete Button (Triggers Delete Action) -->
                    <button class="delete-comment-btn text-red-600 hover:underline ml-2" data-id="{{ $comment->id }}">Delete</button>
                @endif

                <!-- Like Button -->
                <div class="mb-4">
                    <p class="text-lg font-semibold" id="like-count-{{ $comment->id }}">{{ $comment->likes()->count() }} Likes</p>
                    @auth
                        <button
                            class="like-btn {{ auth()->user()->hasLikedComments($comment) ? 'bg-gray-300 text-gray-700' : 'bg-blue-600 text-white' }} py-2 px-4 rounded-lg w-full mt-2"
                            data-comment-id="{{ $comment->id }}"
                            {{ auth()->user()->hasLikedComments($comment) ? 'disabled' : '' }}
                        >
                            {{ auth()->user()->hasLikedComments($comment) ? 'Liked' : 'Like' }}
                        </button>
                    @endauth
                </div>

            </div>




            <!-- Modal Container -->
            <div id="edit-comment-modal-{{ $comment->id }}" class="fixed inset-0 flex items-center justify-center z-50 hidden bg-gray-900 bg-opacity-50">
                <div class="bg-white rounded-lg p-6 w-96">
                    <h4 class="text-lg font-semibold mb-4">Edit Comment</h4>
                    <!-- Edit Form -->
                    <form class="update-comment-form" data-comment-id="{{ $comment->id }}" method="POST">
                        @csrf
                        @method('PUT') <!-- Method spoofing for PUT request -->
                        <textarea name="body" id="comment-text-{{ $comment->id }}" class="form-control mt-2 p-2 w-full border border-gray-300 rounded-lg" rows="4">{{ old('body', $comment->body) }}</textarea>
                        <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg mt-4 hover:bg-blue-700">Update Comment</button>
                    </form>
                    <!-- Close Modal Button -->
                    <button class="mt-4 text-gray-500 hover:text-gray-700" onclick="closeModal({{ $comment->id }})">Close</button>
                </div>
            </div>

        @endforeach
    </div>


    <!-- Add Comment Form -->
    <form id="add-comment-form" action="{{ route('comments.store', $post) }}" method="POST">
        @csrf
        <input type="hidden" name="post_id" value="{{ $post->id }}">
        <div class="form-group mb-4">
            <label for="body" class="block text-sm font-medium text-gray-700">Comment:</label>
            <textarea name="body" id="body" class="form-control mt-2 p-2 w-full border border-gray-300 rounded-lg" rows="4" required></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg w-full hover:bg-blue-700">Post Comment</button>
    </form>
</div>

@endsection
