<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOrOwnerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user(); // Get the authenticated user

        // Extract the user ID from the route (if using route binding or route parameter)
        $resourceOwnerId = $request->route('id'); // Assumes 'id' is the route parameter

        // Check if the user is an admin or the resource owner
        if ($this->isAdmin($user) || $this->isOwner($user, $resourceOwnerId)) {
            return $next($request); // Allow access
        }

        // Optionally, customize this to return a more informative error message
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    private function isAdmin($user)
    {
        return $user->user_type_id === 4 && $user->status_id === 1; // Admin and active
    }

    private function isOwner($user, $resourceOwnerId)
    {
        return $user->id === (int) $resourceOwnerId; // Compare user ID with resource owner ID
    }
}
