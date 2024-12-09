@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-4xl font-semibold text-center mb-6">Create a Post</h1>

        <!-- Form Section -->
        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded-lg px-8 py-6">
            @csrf
            
            <!-- Hidden field for forum_id -->
            <input type="hidden" name="forum_id" value="{{ $forum->id }}">
            
            <!-- Forum Selection -->
            <div class="mb-4">
                <label for="forum_id" class="block text-lg font-medium text-gray-700">{{$forum->name}}</label>
            </div>

            <!-- Title -->
            <div class="mb-4">
                <label for="title" class="block text-lg font-medium text-gray-700">Title</label>
                <input type="text" id="title" name="title" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            </div>

            <!-- Body -->
            <div class="mb-4">
                <label for="body" class="block text-lg font-medium text-gray-700">Body</label>
                <textarea id="body" name="body" class="form-input mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="6" required></textarea>
            </div>


            <!-- Photo Upload -->
            <div class="mb-6">
                <label for="photo" class="block text-lg font-medium text-gray-700">Upload Photo</label>
                <input type="file" id="photo" name="photo" class="mt-1 block w-full text-gray-700 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <p class="text-sm text-gray-500 mt-2">Max size: 2MB</p>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit" class="btn bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                    Create Post
                </button>
            </div>
        </form>
    </div>
@endsection
