@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <p>All users:</p>

    <body>
        <div class="max-w-5xl mx-auto py-8">
            <h1 class="text-5xl">Paginate</h1>
     
            <ul class="py-4">
                @foreach ($users as $index => $user)
                    <li class="py-1 border-b"><a href="{{ route('users.show', ['id' => $user->id]) }}">{{ $user->name }}</a></li>
                @endforeach
            </ul>
            
            <a href="{{ route('users.create')}}">Create User</a>
            {{ $users->links() }}
        </div>
    </body>
@endsection