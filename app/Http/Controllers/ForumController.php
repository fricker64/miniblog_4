<?php

namespace App\Http\Controllers;
use App\Models\Forum;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index()
    {
        $forums = Forum::paginate(10);
        return view('home', ['forums'=> $forums]);
    }

    public function show(Forum $forum, Request $request)
    {
        $sortBy = $request->query('sort_by', 'created_at');
        $posts = $forum->posts()->orderBy($sortBy, 'desc')->paginate(10);
        return view('forums.show', compact('forum','posts'));
    }

    public function create()
    {
        return view('forums.create');
    } 

    /**
     * Store a newly created forum in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the input data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',  // Optional description
        ]);

        // Create a new forum with the validated data
        $forum = Forum::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'user_id' => auth()->id(),  // Store the ID of the authenticated user who created the forum
        ]);

        // Redirect to the forum posts index page, passing the newly created forum
        return redirect()->route('forums.show', ['forum' => $forum->id])
                        ->with('success', 'Forum created successfully!');
    }

}
