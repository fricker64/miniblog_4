@extends('layouts.app')

@section('title', 'Homepage')

@section('content')
    <!-- Dark background for the section -->
    <div class=" text-black">
        <div class="max-w-5xl mx-auto py-8 px-12 bg-gray-800 text-white rounded-lg shadow-lg">
            <h1 class="text-4xl font-extrabold mb-6">Welcome to the Homepage!</h1>
            
            <!-- Display list of forums with styling -->
            <ul class="space-y-4">
                @foreach($forums as $forum)
                    <li class="bg-gray-200 p-4 rounded-lg shadow-md hover:bg-gray-600 transition">
                        <a href="{{ route('forums.show', $forum->id) }}" class="text-xl font-semibold text-blue-400 hover:underline">
                            {{ $forum->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
            
            <!-- Button to create a new forum -->
            <div class="mt-6">
                <a href="{{ route('forums.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg shadow-md hover:bg-blue-600 transition">
                    Create Forum
                </a>
            </div>

            <!-- Pagination for forums -->
            <div class="mt-8">
                {{ $forums->links() }}
            </div>
        </div>
    </div>
@endsection
