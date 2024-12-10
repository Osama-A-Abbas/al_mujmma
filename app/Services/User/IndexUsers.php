<?php

namespace App\Services\User;

use App\Http\Resources\User\UserIndexResource;
use App\Models\User;

class IndexUsers
{
    public function execute()
    {
        $users = User::paginate(10);

        return UserIndexResource::collection($users); // when receiving multiple resources, use collection
    }
}
