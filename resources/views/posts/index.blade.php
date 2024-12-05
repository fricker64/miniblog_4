@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
<div class="bg-dark">
    {{-- <h1>{{ $forum->name }} - Posts</h1> --}}

    <form method="GET" action="{{ route('forum.posts.index', $forum->id) }}">
        <select name="sort_by" onchange="this.form.submit()">
            <option value="created_at">Newest</option>
            <option value="title">Title</option>
        </select>
    </form>
    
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
