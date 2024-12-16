<?php
// App\Services\User\DeleteUser;
namespace App\Services\User;

use App\Models\User;

class DeleteUser
{
    public function execute(int $id)
    {
        // Find the user or throw a 404 if not found
        $user = User::findOrFail($id);

        // Collect user information before deleting
        $userInfo = $user->only(['id', 'email', 'name']);

        // Delete the user
        $user->delete();

        // Return a JSON response
        return response()->json([
            'userInfo' => $userInfo,
            'message' => 'User deleted successfully',
        ], 200);
    }
}
