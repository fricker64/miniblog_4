<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'body' => 'required|string',
        ]);

        $comment = new Comment();
        $comment->body = $request->body;
        $comment->user_id = auth()->id(); // Assumes user is logged in
        $comment->post_id = $post->id;
        $comment->save();

        return redirect()->route('posts.show', $post->id)->with('success', 'Comment added successfully!');
    }

    

    public function edit(Comment $comment)
    {
        // Check if the user owns the comment
        if ($comment->user_id != auth()->id()) {
            return redirect()->route('posts.show', $comment->post_id)->with('error', 'You are not authorized to edit this comment.');
        }

        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        // Validate the input
        $request->validate([
            'body' => 'required|string',
        ]);

        // Check if the user owns the comment
        if ($comment->user_id != auth()->id()) {
            return redirect()->route('posts.show', $comment->post_id)->with('error', 'You are not authorized to update this comment.');
        }

        // Update the comment body
        $comment->body = $request->body;
        $comment->save();

        return redirect()->route('posts.show', $comment->post_id)->with('success', 'Comment updated successfully!');
    }


}
