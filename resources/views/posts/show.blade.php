@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Post Details -->
    <div class="post-details">
        <h1>{{ $post->title }}</h1>
        <p>{{ $post->body }}</p>
        <p>
            By: {{ $post->user ? $post->user->name : 'NO USER' }} 
            | Posted in: <a href="{{ route('forums.show', ['forum' => $post->forum_id]) }}">{{ $post->forum->name }}</a>
        </p>
        <p>Posted on: {{ $post->created_at->format('d M, Y') }}</p>
    </div>

    <p>{{ $post->likes()->count() }} Likes</p>

    <form action="{{ route('posts.like', $post->id) }}" method="POST">
        @csrf
        @auth
            @if(auth()->user()->hasLiked($post))
                <button type="submit" disabled>Liked - Thanks for showing support!</button>  <!-- Show "Liked" if already liked -->
            @else
                <button type="submit">Like</button>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
        @endauth
    </form>

    <!-- Comments Section -->
    <div class="comments-section mt-5">
        <h3>Comments ({{ $post->comments->count() }})</h3>

        <!-- List of Comments -->
        @if($post->comments->isNotEmpty())
            @foreach($post->comments as $comment)
                <div class="comment my-3 p-3 border rounded">
                    <p>{{ $comment->body }}</p>
                    <p>By: {{ $comment->user ? $comment->user->name : 'NO USER' }}</p>
                    <p><small>Posted on: {{ $comment->created_at->format('d M, Y H:i') }}</small></p>
                </div>
            @endforeach
        @else
            <p>No comments yet.</p>
        @endif
    </div>

    <!-- Add Comment Form -->
    <div class="add-comment mt-5">
        <h3>Add a Comment</h3>
        <form action="{{ route('comments.store', $post->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="body">Comment:</label>
                <textarea name="body" id="body" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Post Comment</button>
        </form>
    </div>
</div>
@endsection
