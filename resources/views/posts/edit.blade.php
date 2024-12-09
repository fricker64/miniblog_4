@extends('layouts.app')

@section('content')
<div class="container mx-auto my-5 px-4">
    <h1 class="text-2xl font-semibold mb-4">Edit Post</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Method spoofing for PUT request -->
        
        <div class="form-group mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Title:</label>
            <input type="text" name="title" id="title" class="form-control mt-2 p-2 w-full border border-gray-300 rounded-lg" value="{{ old('title', $post->title) }}" required>
        </div>

        <div class="form-group mb-4">
            <label for="body" class="block text-sm font-medium text-gray-700">Body:</label>
            <textarea name="body" id="body" class="form-control mt-2 p-2 w-full border border-gray-300 rounded-lg" rows="4" required>{{ old('body', $post->body) }}</textarea>
        </div>

        <div class="form-group mb-4">
            <label for="photo" class="block text-sm font-medium text-gray-700">Post Image:</label>
            <input type="file" name="photo" id="photo" class="form-control mt-2 p-2 w-full border border-gray-300 rounded-lg">
            @if($post->photo_path)
                <img src="{{ asset('storage/' . $post->photo_path) }}" alt="Post Image" class="w-32 h-32 object-cover mt-3 rounded-lg shadow-sm">
            @endif
        </div>

        <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg w-full mt-4 hover:bg-blue-700">Update Post</button>
    </form>
    
    <!-- Delete Post Form -->
    <div class="mt-6 bg-white overflow-hidden shadow sm:rounded-lg">
        
        <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
            @csrf
            @method('DELETE')

            <div class="px-4 py-3 text-left ">
                <button type="submit" class="inline-flex justify-center py-2 px-4 text-sm font-medium text-red-600 bg-white border border-transparent rounded-md shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    Delete Post
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
