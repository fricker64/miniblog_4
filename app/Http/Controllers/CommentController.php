<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\CommentActivityNotification;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        if (!auth()->check()) {
            abort(401, 'Unauthorized');
        }

        $request->validate([
            'body' => 'required|string|min:5',
        ]);

        $comment = $post->comments()->create([
            'body' => $request->body,
            'user_id' => auth()->id(),
            'post_id' => $post->id,
        ]);

        // notify author of post about new comment
        $post->user->notify(new CommentActivityNotification($comment, 'comment'));
    
        if ($request->ajax()) {
            
            return response()->json([
                'message' => 'Comment posted successfully',
                'comment' => $comment->load('user'),
                'is_owner' => $comment->user_id === auth()->id(),
            ]);
        }

        return redirect()->back()->with('success', 'Comment posted successfully.');
    }

    public function like(Comment $comment)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Check if the user has already liked this comment
        $existingLike = $comment->likes()->where('user_id', $user->id)->first();
        if (!$existingLike) {
            $comment->likes()->create(['user_id' => $user->id]); // Like

            // Notify the comment author
            if ($comment->user_id !== $user->id) { // Avoid notifying yourself
            }
        }
        
        $comment->user->notify(new CommentActivityNotification($comment, 'comment-like'));
        return response()->json(['likes_count' => $comment->likes()->count()]);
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
            'body' => 'required|string|max:1000',
        ]);

        // Update the comment
        $comment->body = $request->input('body');
        $comment->save();
        
        // Check if the request is AJAX
        if ($request->ajax()) {
            return response()->json([
                'body' => $comment->body,
            'commentId' => $comment->id,
            ]);
        }

        // If it's not an AJAX request, redirect or return a view
        return redirect()->route('posts.show', $comment->post_id)
                        ->with('success', 'Comment updated successfully');
    }

    public function show($id)
    {
        $comment = Comment::findOrFail($id); // Fetch comment by ID
        return view('comments.show', compact('comment'));
    }


    public function destroy(Comment $comment)
    {
        // Check if the user is the owner of the comment
        if ($comment->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Delete the comment
        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully']);
    }


}
