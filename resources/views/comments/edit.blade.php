@extends('layouts.app')

@section('content')
<div class="container mx-auto my-5 px-4">
    <h1 class="text-2xl font-semibold mb-4">Edit Comment</h1>

    <form action="{{ route('comments.update', $comment->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- Method spoofing for PUT request -->
        
        <div class="form-group mb-4">
            <label for="body" class="block text-sm font-medium text-gray-700">Comment:</label>
            <textarea name="body" id="body" class="form-control mt-2 p-2 w-full border border-gray-300 rounded-lg" rows="4" required>{{ old('body', $comment->body) }}</textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded-lg w-full mt-4 hover:bg-blue-700">Update Comment</button>
    </form>
</div>
@endsection
