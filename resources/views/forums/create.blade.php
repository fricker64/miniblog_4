@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create New Forum</h2>

    <!-- Display validation errors -->
    @if($errors->any())
        <div class="alert alert-danger">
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

        <div class="form-group">
            <label for="name">Forum Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="description">Forum Description</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Create Forum</button>
    </form>
</div>
@endsection
