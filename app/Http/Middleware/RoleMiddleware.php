<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $user = Auth::user();

        // Ensure the user has the required role
        if (!$user || !in_array($role, explode(',', $user->role))) {
            return redirect('/home'); // Redirect if the user doesn't have the role
        }

        return $next($request);
    }
}
