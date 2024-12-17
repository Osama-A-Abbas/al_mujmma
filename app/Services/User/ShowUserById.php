<?php
// App\Services\Collector\ShowUserById;

namespace App\Services\User;

use App\Http\Resources\User\UserIndexResource;
use App\Models\User;
use App\Services\General\Auth\ValidateId;

// a general method that will be used to show a collector by id
class ShowUserById
{
/**
 * Execute the service to show a user by ID.
 *
 * @param int $id The ID of the user to display.
 * @return \Illuminate\Http\JsonResponse|UserIndexResource The user resource or an error response.
 */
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
