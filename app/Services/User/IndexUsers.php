<?php

namespace App\Services\User;

use App\Http\Resources\User\UserIndexResource;
use App\Models\User;

class IndexUsers
{
    public function execute()
    {

        // USE ONE OF THE FOLLOWING OR CREATE A SEPERATE FUNCTION FOR EACH
        $users = User::paginate(10); // return paginated users

       // $users = User::all(); // return all users

        return UserIndexResource::collection($users); // when receiving multiple resources, use collection
    }
}
