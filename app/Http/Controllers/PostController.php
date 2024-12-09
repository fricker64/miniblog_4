<?php

namespace App\Http\Controllers;

use App\Notifications\PostActivityNotification;
use Illuminate\Http\Request;
use App\Models\Forum;
use App\Models\Post;

class PostController extends Controller
{
    public function index(Request $request, Forum $forum)
    {
        // Validate the 'sort_by' parameter
        $allowedSorts = ['created_at', 'title'];
        $sortBy = $request->get('sort_by', 'created_at');

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        // Fetch and sort posts
        $posts = $forum->posts()
            ->with(['user', 'likes'])
            ->orderBy($sortBy, 'desc')
            ->paginate(10);

        return view('posts.index', compact('posts', 'forum'));
    }

    public function show(Post $post)
    {
        // Eager-load related data for efficiency
        $post->load(['comments.user', 'user', 'forum']);
        return view('posts.show', compact('post'));
    }

    public function create(Forum $forum)
    {
        return view('posts.create', compact('forum'));
    }

    public function like(Post $post)
    { 
        // Check if the user has already liked the post
        if (auth()->user()->hasLikedPosts($post)) {
            return redirect()->back()->with('error', 'You have already liked this post.');
        }

        // Record the like
        $post->likes()->create([
            'user_id' => auth()->id(),
        ]);

        // Notify the post author
        $post->user->notify(new PostActivityNotification($post, 'like'));

        return redirect()->back()->with('success', 'Post liked successfully!');
    }

    public function store(Request $request)
    {
        //dd($request->all());

        // Validate request data
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'forum_id' => 'required|exists:forums,id', // Validate the forum ID
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image upload
        ]);

        $photoPath = null;

        // Handle photo upload if provided
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('post_photos', 'public');
        }

        // Create the post
        Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => auth()->id(),
            'forum_id' => $request->forum_id,
            'photo_path' => $photoPath,
        ]);

        // Redirect back to the forum page
        return redirect()->route('forums.show', $request->forum_id)
            ->with('success', 'Post created successfully!');
    }

    public function edit(Post $post)
    {
        // Check if the user owns the post
        if ($post->user_id != auth()->id()) {
            return redirect()->route('posts.show', $post->id)->with('error', 'You are not authorized to edit this post.');
        }

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        // Validate input
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate the photo
        ]);

        // Check if the user owns the post
        if ($post->user_id != auth()->id()) {
            return redirect()->route('posts.show', $post->id)->with('error', 'You are not authorized to update this post.');
        }

        // Update the post details
        $post->title = $request->title;
        $post->body = $request->body;

        // Handle photo update if new photo is uploaded
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('post_photos', 'public');
            $post->photo_path = $photoPath;
        }

        $post->save();

        return redirect()->route('posts.show', $post->id)->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified post from the database.
     */
    public function destroy(Post $post)
    {
        // Check if the currently authenticated user owns the post
        if (auth()->id() !== $post->user_id) {
            abort(403, 'Unauthorized action.');
        }

        // Delete the post
        $post->delete();

        // Redirect back with a success message
        return redirect()->route('dashboard')->with('status', 'Post deleted successfully.');
    }

}
