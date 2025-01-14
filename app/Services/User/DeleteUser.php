<?php
namespace App\Services\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DeleteUser
{
    /**
     * Delete a user by their ID.
     *
     * @param int $id The ID of the user to delete.
     *
     * @return array An array containing the following keys:
     *   - authorized: A boolean indicating whether the request was authorized.
     *   - message: A message indicating why the request was not authorized, if applicable.
     *   - deleted_user_info: An array containing the deleted user's ID, email, and name.
     *   - delete_by: An array containing the user who made the request's ID, name, email, and user_type_id.
     */
    public function execute(int $id)
    {

        // Find the user or throw a 404 if not found
        $user = User::findOrFail($id);

        // Delete the user
        $user->delete();

        return [
            'authorized' => true,
            'deleted_user_info' => $user,
            'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
    }

    private function isAdmin($user)
    {
        // '===' is used for strict comparison and returns a *boolean value: true or false*
        return $user->user_type_id === 4 && $user->status_id === 1;
                            // admin && active
    }
}
