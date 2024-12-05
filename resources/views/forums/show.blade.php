@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
    <div class="bg-dark">
        {{-- Optional: Display forum name --}}
        <h1>{{ $forum->name }} - Posts</h1>

        <!-- Sort by dropdown form -->
        <form method="GET" action="{{ route('forums.show', $forum->id) }}">
            <select name="sort_by" onchange="this.form.submit()">
                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Newest</option>
                <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Title</option>
            </select>
        </form>

        <!-- Display posts -->
        @foreach($posts as $post)
            <div>
                <h3>{{ $post->title }}</h3>
                <p>{{ $post->body }}</p>
                <p>By: {{ $post->user ? $post->user->name : 'NO USER' }}</p>
                <a href="{{ route('posts.show', $post->id) }}">Read More</a>
            </div>
        @endforeach
    </div>
@endsection
