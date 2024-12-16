<?php
// App\Services\Collector\ShowAuthUser;

namespace App\Services\Collector;

use App\Http\Resources\Collector\CollectorIndexResource;
use App\Http\Resources\User\UserIndexResource;
use App\Models\Collector;

// show the authentacted collectror, the collector must be logged in to use this function
// will be used to return private data, like personal profile data, full data of the collector
class ShowAuthUser
{
    public function execute()
    {
        $user = auth()->user();


        if (!$user) {
            return response()->json(['message' => 'Collector not found.'], 404);
        }

        return new UserIndexResource($user);
    }
}
