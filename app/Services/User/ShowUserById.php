<?php
// App\Services\Collector\ShowUserById;

namespace App\Services\Collector;

use App\Http\Resources\User\UserIndexResource;
use App\Models\User;
use App\Services\General\Auth\ValidateId;

// a general method that will be used to show a collector by id
class ShowUserById
{
    public function execute(int $id)
    {
        //made the function static because it doesn't depend on a state, thus it could be called like this
        $validationResponse = ValidateId::validateUserId($id);

        if ($validationResponse) {
            return $validationResponse;
        }

        $user = User::findOrFail($id);


        if (!$user) {
            return response()->json(['message' => 'Collector not found.'], 404);
        }

        return new UserIndexResource($user);
    }


}
