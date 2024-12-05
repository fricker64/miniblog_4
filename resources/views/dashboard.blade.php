<!-- resources/views/dashboard.blade.php -->

@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Dashboard</h1>

        <!-- Display success message if any -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form to create a new post -->
        <form method="POST" action="{{ route('dashboard.store') }}">
            @csrf
            <div class="form-group">
                <label for="title">Post Title</label>
                <input type="text" name="title" class="form-control" id="title" required>
            </div>
            <div class="form-group">
                <label for="body">Post Body</label>
                <textarea name="body" class="form-control" id="body" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Create Post</button>
        </form>

        <hr>

        <h2>Your Posts</h2>

        <!-- Display the user's posts -->
        @foreach($posts as $post)
            <div class="post">
                <h3>{{ $post->title }}</h3>
                <p>{{ $post->body }}</p>
                <p><small>Created at: {{ $post->created_at->toFormattedDateString() }}</small></p>
            </div>
            <hr>
        @endforeach
    </div>
@endsection
