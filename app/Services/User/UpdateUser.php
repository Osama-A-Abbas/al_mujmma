<?php
// App\Services\User\UpdateUser;
namespace App\Services\User;

use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UpdateUser
{

    /**
     * Updates the user's profile information.
     *
     * @param UpdateUserRequest $request
     * @return JsonResponse
     */
    public function execute(UpdateUserRequest $request)
    {
        Log::info('Raw Request Data: ', request()->all());

        // Check if the user is authenticated
        $user = auth()->user();

        if ($request->user()->id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        // Log user details before update
        Log::info('User before update: ', $user->toArray());

        // Validate request data
        $validatedData = $request->validated();

        // Log validated data
        Log::info('Validated data: ', $validatedData);

        // Handle password hashing if password is present
        if (isset($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        }

        // Fill the user model with new data
        $user->fill($validatedData);

        // Check if there are any changes to update
        if ($user->isDirty()) {
            // Log that changes are detected
            Log::info('Changes detected. Updating user.');

            // Update the user with the validated data
            $user->save();

            // Log user details after update
            Log::info('User after update: ', $user->toArray());

            return response()->json([
                'message' => 'Profile updated successfully.',
                'user' => $user
            ], 200);
        }

        // Log that no changes were detected
        Log::info('No changes detected.');

        return response()->json([
            'message' => 'No changes detected.',
            'user' => $user
        ], 200);
    }

    // For updating only status by admin
    public function adminUpdateUserStatus(int $id, UpdateUserRequest $request)
    {
        try{
            $user = User::findOrFail($id);
            $user->status_id = $request->validated('status_id');
            $user->save();

            return response()->json(['message' => 'User status updated successfully.']);
        }
        catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update user status.'], 500);
        }
    }
}
