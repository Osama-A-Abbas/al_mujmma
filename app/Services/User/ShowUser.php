<?php
// App\Services\Collector\ShowAuthUser;

namespace App\Services\User;

use App\Http\Resources\User\UserIndexResource;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;

// show the authentacted user, the user must be logged in to use this function
// will be used to return private data, like personal profile data, full data of the user
class ShowUser
{
    public function execute(int $user_id)
    {
        try {
            $user = User::findOrFail($user_id);

            return response()->json([
                'success' => true,
                'data' => $user,
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'User not found.'], 404);
        }
    }
}
