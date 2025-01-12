<?php
namespace App\Services\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
//use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Notifications\UserNotification;
class CreateUser //store method in UserController
{
    public function execute(RegisterUserRequest $request): User
    {
        $user = new User;
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->password = Hash::make($request->password); // Directly using facade hasher
        $user-> user_type_id = $request->user_type_id;
        // $user->wallet_id = $request->wallet_id;
        //$user->save();
        return $user;
    }
}

