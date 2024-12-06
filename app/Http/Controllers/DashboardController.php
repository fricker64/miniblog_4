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

        return view('dashboard', compact('posts', 'comments', 'likedPosts'));
    }


    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);


        // THIS NEEDS TO BE CHANGED
        // THEY WONT CREATE POSTS HERE, BUT THEY SHOULD BE ABLE TO VIEW AND EDIT THEIR OWN POSTS
        // ALSO VIEW LIKES N STUFF MAYBE IDK

        // Create a new post for the authenticated user
        auth()->user()->posts()->create([
            'title' => $request->input('title'),
            'body' => $request->input('body'),
        ]);

        // Redirect back to the dashboard with a success message
        return redirect()->route('dashboard')->with('success', 'Post created successfully!');
    }
}
