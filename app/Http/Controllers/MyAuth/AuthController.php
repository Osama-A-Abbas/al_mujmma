<?php

namespace App\Http\Controllers\MyAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Models\User;
use App\Services\General\Auth\RegisterService;
use Illuminate\Http\Request;
use App\Services\General\Auth\LoginService;
use App\Services\General\Auth\LogoutService;
use App\Services\General\OTP\OtpService;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\VerifyOtpRequest;

class AuthController extends Controller
{

    protected $registerService;
    protected $loginService;
    protected $logoutService;
    protected $otpService;

     // AuthController constructor.
    public function __construct(RegisterService $registerService, LoginService $loginService, LogoutService $logoutService, OtpService $otpService)
    {
        $this->registerService = $registerService;
        $this->loginService = $loginService;
        $this->logoutService = $logoutService;
        $this->otpService = $otpService;

    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(RegisterUserRequest $request)
    {
        return $this->registerService->register($request);
    }

    public function login(LoginRequest $request)
    {
        return $this->loginService->login($request);
    }

    public function logout(Request $request)
    {
        return $this->logoutService->logout($request);
    }

    public function verifyOtp(VerifyOtpRequest $request)
    {
        return $this->otpService->verifyOtp($request);
    }
}
