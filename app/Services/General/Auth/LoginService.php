<?php
// App\Services\General\Auth\LoginService;
namespace App\Services\General\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\General\OTP\OtpService;
use Laravel\Sanctum\HasApiTokens;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\User\UserOtpResource;
use App\Models\User;

class LoginService
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function login(LoginRequest $request)
    {

        // Attempt authentication
        if (!Auth::attempt($request->validated())) { // the validated function will applay the rules defined in the LoginRequest, if you pass the request directly *IT WONT WORK!!*
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Get the authenticated user
        $user = Auth::user();

        // Revoke all existing tokens
        $user->tokens()->delete();  // this line solves the multiple token issue /// NO ERROR HERE!! only VScode issue

        // Generate OTP and set expiration time and save them in the users_table
        $this->otpService->generateAndSaveOtpForLogin($user);

        // Return user data and OTP details
        return new UserOtpResource($user);
    }
}
