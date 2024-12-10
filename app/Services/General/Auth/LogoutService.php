<?php
// App\Services\General\Auth\LogoutService;
namespace App\Services\General\Auth;

use Illuminate\Http\Request;


class LogoutService
{


public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json(['message' => 'Logged out successfully']);
}

}
