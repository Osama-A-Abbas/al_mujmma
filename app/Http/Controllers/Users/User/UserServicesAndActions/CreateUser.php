<?php
namespace App\Http\Controllers\Users\User\UserServicesAndActions;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
//use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\Auth\RegisterUserRequest;

class CreateUser
{
    public function execute(RegisterUserRequest $request): User
    {
        $user = new User;
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->password = Hash::make($request->password); // Directly using facade hasher
        $user-> user_type_id = $request->user_type_id;
        $user->save();
        return $user;
    }
}

