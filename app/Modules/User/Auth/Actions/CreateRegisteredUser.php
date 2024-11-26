<?php
namespace App\Modules\User\Auth\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateRegisteredUser
{
    public function execute($request): User
    {
        $user = new User;
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->password = Hash::make($request->password); // Directly using facade hasher
        $user-> user_type_id = $request->user_type_id;
        // $user->save();
        return $user;
    }
}

