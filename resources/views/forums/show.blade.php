@extends('layouts.app')

@section('content')
    <div class="bg-dark py-8">
        <!-- Forum Header with title centered, sort dropdown, and create post button aligned -->
        <div class="max-w-5xl mx-auto px-6">
            <div class="flex justify-between items-center">

                <form method="GET" action="{{ route('forums.show', ['forum' => $forum->id]) }}" class="w-1/4">
                    <select name="sort_by" onchange="this.form.submit()" class="bg-gray-700 text-white px-4 py-2 rounded-md w-full">
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Newest</option>
                        <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Title</option>
                    </select>
                </form>

                <!-- Forum Name in the center, taking available space -->
                <h1 class="text-4xl font-semibold text-center text-black flex-grow">{{ $forum->name }}</h1>
                
                <!-- Create Post Button on the right -->
                <a href="{{ route('posts.create', $forum->id) }}" class="btn bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">Create Post</a>
            </div>

            <!-- Sort by dropdown form aligned to the left -->
            <div class="mt-4 flex justify-start">
                
            </div>
        </div>

        <!-- Include the posts.index view to show posts under the forum -->
        @include('posts.index', [
            'posts' => $posts,
            'title' => $forum->name . ' Posts',
            'isForumPage' => true,
        ])
    </div>
@endsection
