<?php

namespace App\Http\Controllers\MyAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Services\General\Auth\RegisterService;
use Illuminate\Http\Request;
use App\Services\General\Auth\LoginService;
use App\Services\General\Auth\LogoutService;
class AuthController extends Controller
{

    protected $registerService;
    protected $loginService;
    protected $logoutService;

     // AuthController constructor.
    public function __construct(RegisterService $registerService, LoginService $loginService, LogoutService $logoutService)
    {
        $this->registerService = $registerService;
        $this->loginService = $loginService;
        $this->logoutService = $logoutService;

    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(RegisterUserRequest $request)
    {
        return $this->registerService->register($request);
    }

    public function login(Request $request)
    {
        return $this->loginService->login($request);
    }

    public function logout(Request $request)
    {
        return $this->logoutService->logout($request);
    }
}
