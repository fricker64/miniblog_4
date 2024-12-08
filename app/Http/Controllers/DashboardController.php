<?php

namespace App\Http\Controllers;

use App\Models\Post;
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

        // Fetch posts the user has liked
        $likedPosts = Post::whereIn('id', $user->likes()->pluck('likeable_id'))->get();

        $notifications = $user->notifications; // Fetch all notifications for the user

        return view('dashboard', compact('posts', 'comments', 'likedPosts'));
    }
}
