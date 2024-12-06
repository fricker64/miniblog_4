@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
    <div class="bg-gray-100 py-8 px-4 sm:px-6 lg:px-8">
        {{-- Forum Name --}}
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ $forum->name }} - Posts</h1>
        </div>

        <!-- Sort by dropdown form -->
        <div class="mb-6">
            <form method="GET" action="{{ route('forums.show', $forum->id) }}">
                <label for="sort_by" class="text-gray-800">Sort by:</label>
                <select name="sort_by" id="sort_by" onchange="this.form.submit()" class="border rounded-md p-2 ml-2 w-24">
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Newest</option>
                    <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Title</option>
                </select>
            </form>
        </div>

        <!-- Display posts -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($posts as $post)
                <div class="bg-white p-4 rounded-lg shadow-lg">
                    <h3 class="text-xl font-semibold">{{ $post->title }}</h3>
                    <p class="mt-2">{{ Str::limit($post->body, 100) }}</p>
                    <p class="mt-2 text-sm text-gray-500">By: 
                        <a href="{{ route('profile.show', $post->user->id) }}" class="text-blue-500">{{ $post->user->name }}</a>
                    </p>
                    <a href="{{ route('posts.show', $post->id) }}" class="text-blue-600 hover:underline mt-2 inline-block">Read More</a>
                </div>
            @endforeach
        </div>
        <div class="pagination mt-4">
            {{ $posts->links() }}
        </div>        
    </div>
@endsection
