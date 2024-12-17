<?php
namespace App\Services\User;

use App\Models\User;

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
        // Get the auth user
        $authUser = auth()->user();
        // Find the user or throw a 404 if not found
        $user = User::findOrFail($id);

        // Authorization check: check if the auth user owns the resource (deleting his own account)
        // or the auth user is an admin
        if ($user->id !== $authUser->id && !$this->isAdmin($authUser)) {
            return [
                'authorized' => false,
                'message' => 'You are not authorized to delete this user.'
            ];
        }

        // Collect user information before deleting
        $userInfo = $user->only(['id', 'email', 'name']);

        // Delete the user
        $user->delete();

        return [
            'authorized' => true,
            'deleted_user_info' => $userInfo,
            'delete_by' => $authUser->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
    }

    private function isAdmin($user)
    {
        // '===' is used for strict comparison and returns a *boolean value: true or false*
        return $user->user_type_id === 4 && $user->status_id === 1;
                            // admin && active
    }
}
