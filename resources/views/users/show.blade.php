@extends('layouts.app')

@section('title', 'User Details')

@section('content')
        <ul>
            <li>Name: {{$user->name}}</li>
            <li>E-mail: {{$user->email}}</li>
            <li>Posts: {{$user->posts_count}}</li>
            <li>Likes: {{$user->likes_count}}</li>
        </ul>
@endsection
