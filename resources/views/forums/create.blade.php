@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-6 bg-gray-800 text-white rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold mb-6">Create New Forum</h2>

    <!-- Display validation errors -->
    @if($errors->any())
        <div class="bg-red-500 text-white p-4 mb-6 rounded-md">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Create Forum Form -->
    <form action="{{ route('forums.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-lg font-semibold">Forum Name</label>
            <input type="text" name="name" id="name" class="w-full p-3 mt-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none" value="{{ old('name') }}" required>
        </div>

        <div class="mb-6">
            <label for="description" class="block text-lg font-semibold">Forum Description</label>
            <textarea name="description" id="description" class="w-full p-3 mt-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="w-full bg-blue-500 text-white py-3 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">Create Forum</button>
    </form>
</div>
@endsection
