<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerOnlyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user(); // Get the authenticated user

        // Extract the user ID from the route parameter (assumes 'id' is used in routes)
        $resourceOwnerId = $request->route('id');

        if ($this->isOwner($user, $resourceOwnerId)) {
            return $next($request); // Allow access if the user is the owner
        }

        return response()->json(['error' => 'Unauthorized - Only the owner can access this resource'], 403);
    }

    private function isOwner($user, $resourceOwnerId)
    {
        return $user->id === (int) $resourceOwnerId; // Strict comparison of IDs
    }
}
