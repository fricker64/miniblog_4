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
}
