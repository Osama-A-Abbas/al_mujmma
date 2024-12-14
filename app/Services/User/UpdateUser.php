<?php
// App\Services\User\UpdateUser;
namespace App\Services\User;

use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\User\UserIndexResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UpdateUser
{
    public function execute(UpdateUserRequest $request)
    {
        // Check if the user is authenticated
        $user = auth()->user();

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $orginalUserData = $user->toArray();

        if (isset($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        }

        if (request()->has('password')) {
            $hashedPassword = Hash::make($request->passowrd);
        }
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => $request->password
        ]);

        return request()->json([
            'message' => 'User updated successfully.',
            'Old Data' => $orginalUserData,
            'New Data' => $user
        ]);
    }
}









// public function execute(UpdateUserRequest $request)
// {
//     // Check if the user is authenticated
//     $user = auth()->user();

//     if (!$user) {
//         return response()->json(['message' => 'User not found.'], 404);
//     }

//     // Log user details before update
//     Log::info('User before update: ', $user->toArray());

//     // Validate request data
//     $validatedData = $request->validated();

//     // Log validated data
//     Log::info('Validated data: ', $validatedData);

//     // Handle password hashing if password is present
//     if (isset($validatedData['password'])) {
//         $validatedData['password'] = bcrypt($validatedData['password']);
//     }

//     // Check if there are any changes to update
//     if ($user->isDirty()) {
//         // Log that changes are detected
//         Log::info('Changes detected. Updating user.');

//         // Update the user with the validated data
//         $user->update($validatedData);

//         // Log user details after update
//         Log::info('User after update: ', $user->toArray());

//         return response()->json([
//             'message' => 'Profile updated successfully.',
//             'user' => $user
//         ], 200);
//     }

//     // Log that no changes were detected
//     Log::info('No changes detected.');

//     return response()->json([
//         'message' => 'No changes detected.',
//         'user' => $user
//     ], 200);
// }
