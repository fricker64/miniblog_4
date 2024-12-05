@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Create a Post</h1>

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="body">Body</label>
                <textarea id="body" name="body" class="form-control" rows="5" required></textarea>
            </div>

            <div class="form-group">
                <label for="forum_id">Select Forum</label>
                <select name="forum_id" id="forum_id" class="form-control">
                    @foreach ($forums as $forum)
                        <option value="{{ $forum->id }}">{{ $forum->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Create Post</button>
        </form>
    </div>
@endsection
