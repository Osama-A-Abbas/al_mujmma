<?php
// App\Services\General\Auth\LoginService;
namespace App\Services\General\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\General\OTP\OtpService;
use Laravel\Sanctum\HasApiTokens;

class LoginService
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();

        $this->otpService->setOtpForUser($user);

        //$token = $user->createToken('API Token')->plainTextToken;


        // return response()->json([
        //     'message' => 'Login successful',
        //     'token' => $token,
        //     'user' => $user,
        // ]);

          return response()->json([
            'message' => 'Please enter the OTP code sent to your email',
            'user' => $user,
        ]);
    }

}
