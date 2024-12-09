@extends('layouts.app')

@section('content')
    <div class="container mx-auto my-5 px-4">
        <h1 class="text-3xl font-semibold mb-4">Dashboard</h1>

        <!-- Display success message if any -->
        @if(session('success'))
            <div class="alert alert-success mb-4 text-green-600">
                {{ session('success') }}
            </div>
        @endif

        
        <!-- Notifications Section -->
        <h2 class="text-2xl font-semibold mb-4">Notifications</h2>
        
        <div class="flex justify-between">
            <!-- New Notifications (Unread) on the Left -->
            <div class="w-1/2 pr-4">
                <h3 class="text-xl font-semibold mb-2">New Notifications</h3>

                <!-- Mark as Read button -->
                <form action="{{ route('notifications.read') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-blue-600 hover:underline">Mark all as read</button>
                </form>

                <div class="bg-white p-4 border rounded-lg shadow-sm mb-4">
                    @forelse(auth()->user()->unreadNotifications as $notification)
                        <div class="notification mb-4">
                            @if(isset($notification->data['action']) && $notification->data['action'] === 'like')
                                <p>
                                    <a href="{{ route('user.dashboard', $notification->data['liked_by_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['liked_by_name'] }}
                                    </a>
                                    liked your post: 
                                    <a href="{{ route('posts.show', $notification->data['post_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['post_title'] }}.
                                    </a>
                                </p>
                            @elseif (isset($notification->data['action']) && $notification->data['action'] === 'comment')
                                <p>
                                    Your post
                                    <a href="{{ route('posts.show', $notification->data['post_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['post_title'] }}
                                    </a>
                                    has a new comment by
                                    <a href="{{ route('user.dashboard', $notification->data['commented_by_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['commented_by_name'] }}.
                                    </a>
                                     
                                </p>
                            @elseif (isset($notification->data['action']) && $notification->data['action'] === 'comment-like')
                                <p>
                                    <a href="{{ route('user.dashboard', $notification->data['liked_by_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['liked_by_name'] }}.
                                    </a>
                                    liked your comment on
                                    <a href="{{ route('posts.show', $notification->data['post_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['post_title'] }}.
                                    </a>
                                </p>
                            @endif
                            <small class="text-gray-500">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p>No new notifications.</p>
                    @endforelse
                </div>
            </div>

            <!-- Past Notifications (Read) on the Right -->
            <div class="w-1/2 pl-4">

                <h3 class="text-xl font-semibold mb-2">Past Notifications</h3>
                
                <!-- Clear All Button -->
                <form method="POST" action="{{ route('notifications.clearAll') }}">
                    @csrf
                    <button type="submit" class="text-blue-600 hover:underline">
                        Clear All Notifications
                    </button>
                </form>

                <div class="bg-white p-4 border rounded-lg shadow-sm mb-4">
                    @forelse(auth()->user()->readNotifications as $notification)
                        <div class="notification mb-4">
                            @if(isset($notification->data['action']) && $notification->data['action'] === 'like')
                                <p>
                                    <a href="{{ route('user.dashboard', $notification->data['liked_by_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['liked_by_name'] }}
                                    </a>
                                    liked your post: 
                                    <a href="{{ route('posts.show', $notification->data['post_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['post_title'] }}.
                                    </a>
                                </p>
                            @elseif (isset($notification->data['action']) && $notification->data['action'] === 'comment')
                                <p>
                                    Your post
                                    <a href="{{ route('posts.show', $notification->data['post_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['post_title'] }}
                                    </a>
                                    has a new comment by
                                    <a href="{{ route('user.dashboard', $notification->data['commented_by_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['commented_by_name'] }}.
                                    </a>
                                     
                                </p>
                            @elseif (isset($notification->data['action']) && $notification->data['action'] === 'comment-like')
                                <p>
                                    <a href="{{ route('user.dashboard', $notification->data['liked_by_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['liked_by_name'] }}.
                                    </a>
                                    liked your comment on
                                    <a href="{{ route('posts.show', $notification->data['post_id']) }}" class="text-blue-600 hover:underline">
                                        {{ $notification->data['post_title'] }}.
                                    </a>
                                </p>
                            @endif
                            <small class="text-gray-500">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p>No past notifications.</p>
                    @endforelse
                </div>
            </div>
        </div>


        <hr class="my-6">

        <!-- User's Posts Section -->
        <h2 class="text-2xl font-semibold mb-4">Your Posts</h2>
        @foreach($posts as $post)
            <div class="post bg-white p-4 border rounded-lg shadow-sm mb-4 flex items-center justify-between">
                <!-- Left Side: Post Details -->
                <div class="w-3/4">
                    <h3 class="text-xl font-bold mb-2">{{ $post->title }}</h3>
                    <p class="text-gray-700">{{ $post->body }}</p>
                    <p class="text-sm text-gray-500 mt-2">
                        Created at: {{ $post->created_at->toFormattedDateString() }} 
                        | <a href="{{ route('posts.show', $post->id) }}" class="text-blue-600 hover:underline">View Post</a>
                        | <a href="{{ route('posts.edit', $post->id) }}" class="text-blue-600 hover:underline">Edit Post</a>
                    </p>
                </div>

                <!-- Right Side: Post Photo -->
                @if($post->photo_path)
                    <div class="w-1/4 ml-4">
                        <img src="{{ asset('storage/' . $post->photo_path) }}" alt="Post Image" class="w-full h-64 object-cover rounded-lg shadow-sm">
                    </div>
                @endif
            </div>
        @endforeach

        <hr class="my-6">

        <!-- User's Comments Section -->
        <h2 class="text-2xl font-semibold mb-4">Your Comments</h2>
        @foreach($comments as $comment)
            <div class="comment bg-white p-4 border rounded-lg shadow-sm mb-4">
                <p class="text-gray-700">{{ $comment->body }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    On: <a href="{{ route('posts.show', $comment->post->id) }}" class="text-blue-600 hover:underline">{{ $comment->post->title }}</a>
                    | Posted on: {{ $comment->created_at->toFormattedDateString() }}
                    | <a href="{{ route('comments.edit', $comment->id) }}" class="text-blue-600 hover:underline">Edit Comment</a>
                </p>
            </div>
        @endforeach

        <hr class="my-6">

        <!-- User's Liked Posts Section -->
        <h2 class="text-2xl font-semibold mb-4">Your Liked Posts</h2>
        @foreach($likedPosts as $post)
        <div class="liked-post bg-white p-4 border rounded-lg shadow-sm mb-4 flex items-center justify-between">
            <!-- Left Side: Post Details -->
            <div class="w-3/4">
                <h3 class="text-xl font-bold mb-2">{{ $post->title }}</h3>
                <p class="text-gray-700">{{ $post->body }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    Liked on: 
                    @php
                        $like = $post->likes()->where('user_id', auth()->user()->id)->first();
                    @endphp
                    @if($like)
                        {{ $like->created_at->toFormattedDateString() }}
                    @else
                        Not liked yet
                    @endif
                    | <a href="{{ route('posts.show', $post->id) }}" class="text-blue-600 hover:underline">View Post</a>
                </p>
            </div>
        
            <!-- Right Side: Post Photo -->
            @if($post->photo_path)
                <div class="w-1/4 ml-4">
                    <img src="{{ asset('storage/' . $post->photo_path) }}" alt="Post Image" class="w-full h-64 object-cover rounded-lg shadow-sm">
                </div>
            @endif
        </div>        
        @endforeach

        <hr class="my-6">

        <!-- User's Liked Comments Section -->
        <h2 class="text-2xl font-semibold mb-4">Your Liked Comments</h2>
        @foreach($likedComments as $comment)
            <div class="liked-comment bg-white p-4 border rounded-lg shadow-sm mb-4">
                <p class="text-gray-700">{{ $comment->body }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    On: <a href="{{ route('posts.show', $comment->post->id) }}" class="text-blue-600 hover:underline">{{ $comment->post->title }}</a>
                    | Liked on: 
                    @php
                        $like = $comment->likes()->where('user_id', auth()->user()->id)->first();
                    @endphp
                    @if($like)
                        {{ $like->created_at->toFormattedDateString() }}
                    @else
                        Not liked yet
                    @endif
                    | <a href="{{ route('user.dashboard', $comment->user->id) }}" class="text-blue-600 hover:underline">By {{ $comment->user->name }}</a>
                </p>
            </div>
        @endforeach

    </div>
@endsection
