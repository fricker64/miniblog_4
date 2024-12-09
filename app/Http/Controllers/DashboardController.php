<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Fetch user's posts
        $posts = $user->posts;

        // Fetch user's comments
        $comments = $user->comments;

        // Fetch posts the user has liked (filter by likeable_type being 'App\Models\Post')
        $likedPosts = Post::whereIn('id', $user->likes()->where('likeable_type', Post::class)->pluck('likeable_id'))->get();

        // Fetch comments the user has liked (filter by likeable_type being 'App\Models\Comment')
        $likedComments = Comment::whereIn('id', $user->likes()->where('likeable_type', Comment::class)->pluck('likeable_id'))->get();

        $notifications = $user->notifications; // Fetch all notifications for the user

        return view('dashboard', compact('posts', 'comments', 'likedPosts', 'likedComments'));
    }

    public function show(User $user)
    {
        // if $user == auth()->user();
        // Fetch another user's posts, comments, and liked posts
        $posts = $user->posts;
        $comments = $user->comments;

        // Fetch posts the user has liked (filter by likeable_type being 'App\Models\Post')
        $likedPosts = Post::whereIn('id', $user->likes()->where('likeable_type', Post::class)->pluck('likeable_id'))->get();

        // Fetch comments the user has liked (filter by likeable_type being 'App\Models\Comment')
        $likedComments = Comment::whereIn('id', $user->likes()->where('likeable_type', Comment::class)->pluck('likeable_id'))->get();

        return view('users.dashboard', compact('user', 'posts', 'comments', 'likedPosts', 'likedComments'));
    }
}
