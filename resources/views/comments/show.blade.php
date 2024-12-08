@extends('layouts.app')

@section('content')
    <div class="container mx-auto my-5 px-4">
        <h1 class="text-3xl font-semibold mb-4">Comment</h1>

        <div class="comment bg-white p-4 border rounded-lg shadow-sm mb-4">
            <p class="text-gray-700">{{ $comment->body }}</p>
            <p class="text-sm text-gray-500 mt-2">
                On: <a href="{{ route('posts.show', $comment->post->id) }}" class="text-blue-600 hover:underline">{{ $comment->post->title }}</a>
                | Posted on: {{ $comment->created_at->toFormattedDateString() }}
            </p>
        </div>
    </div>
@endsection
