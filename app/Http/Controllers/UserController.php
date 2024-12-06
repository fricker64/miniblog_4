<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(15);
        return view('users.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'email' => 'required|email|unique:users',
            'dob' => 'required|date',
            //'role' => 'sometimes|in:admin,owner,user,guest',  
        ]);

        //$role = $request->role ?? 'user'; // default role

        // Create a new user
        User::create([
            'name' => $request->name,
            'password' => Hash::make($request->password), // Encrypt the password
            'email' => $request->email,
            'dob' => $request->dob,
            //'role' => $request->role, // Store the selected role
        ]);

        // Redirect to the Users Index page
        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }


    /**
     * Display the specified resource (for admins).
     */
    public function show($id)
    {
        $user = User::withCount('posts')->withCount('likes')->findOrFail($id);
        return view('users.show', compact('user'));
    }

    /**
     * Remove the specified resource from storage (for admins).
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }
}
