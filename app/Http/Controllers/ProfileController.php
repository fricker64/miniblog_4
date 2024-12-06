<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        // Return the current logged-in user's profile to edit.
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function show($id)
    {
        // Retrieve the user by the ID
        $user = User::findOrFail($id);

        // Return the profile view with the specific user
        return view('profile.show', [
            'user' => $user,
        ]);
    }


    /**
     * Update the user's profile information.
     */
    public function updateEmail(ProfileUpdateRequest $request): RedirectResponse
    {
        // Fill the user's details with the validated data
        $request->user()->fill($request->validated());

        // If the email is changed, nullify the verification date (you'll need to verify it again)
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // Save the user data
        $request->user()->save();

        // Redirect back to the profile edit page with a success message
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        // Validate the input
        $request->validate([
            'current_password' => ['required', 'current_password'], // Verify current password
            'password' => ['required', 'confirmed', 'min:5'], // New password rules
        ]);

        // Update the password
        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Validate password before deleting the account
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Logout the user
        Auth::logout();

        // Delete the user from the database
        $user->delete();

        // Invalidate the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to home after deletion
        return Redirect::to('/');
    }
}
