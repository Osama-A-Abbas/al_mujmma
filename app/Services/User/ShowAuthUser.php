<?php
// App\Services\Collector\ShowAuthUser;

namespace App\Services\User;

use App\Http\Resources\User\UserIndexResource;
use Illuminate\Support\Facades\Log;

// show the authentacted user, the user must be logged in to use this function
// will be used to return private data, like personal profile data, full data of the user
class ShowAuthUser
{
    public function execute()
    {
        Log::info('Authorization Header: ' . request()->header('Authorization'));
        Log::info('Is User Authenticated: ' . (auth()->check() ? 'Yes' : 'No'));

        $user = auth()->user();
        Log::info('Authorization Header: ' . request()->header('Authorization'));
        Log::info('Is User Authenticated: ' . (auth()->check() ? 'Yes' : 'No'));


        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        return new UserIndexResource($user);
    }
}
