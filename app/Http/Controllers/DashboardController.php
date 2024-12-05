<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Retrieve posts for the authenticated user
        $posts = auth()->user()->posts;

        // Return the dashboard view with the posts
        return view('dashboard', compact('posts'));
    }

    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Create a new post for the authenticated user
        auth()->user()->posts()->create([
            'title' => $request->input('title'),
            'body' => $request->input('body'),
        ]);

        // Redirect back to the dashboard with a success message
        return redirect()->route('dashboard')->with('success', 'Post created successfully!');
    }
}
