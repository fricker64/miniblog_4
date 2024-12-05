<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Forum;
use App\Models\Post;

class PostController extends Controller
{
    public function index(Forum $forum, Request $request)
    {
        $sortBy = $request->query('sort_by', 'created_at');
        $posts = $forum->posts()->orderBy($sortBy, 'desc')->get();
        return view('posts.index', compact('forum', 'posts'));
    }

    public function show(Post $post, Request $request)
    {
        // Eager load related data: comments and their associated users
        $post->load(['comments.user', 'user', 'forum']);
        return view('posts.show', compact('post'));
    }
    public function create()
    {
        $forums = Forum::all();
        return view('posts.create', compact('forums'));
    }

    public function like(Post $post)
    {
        // Check if the user has already liked the post
        if(auth()->user()->hasLiked($post)) {
            return redirect()->back()->with('error', 'You have already liked this post.');
        }
    
        // Create a new like for the post
        $post->likes()->create([
            'user_id' => auth()->id(),
        ]);
    
        return redirect()->back()->with('success', 'Post liked successfully!');
    }   

}
