<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\RegisterUserRequest;
use App\Modules\User\Auth\Services\RegisterService;
use Illuminate\Http\Request;

class RegisterUserController extends Controller
{
    protected $RegisterService;

    public function __construct(RegisterService $RegisterService)
    {
        $this->RegisterService = $RegisterService;
    }

    public function register(RegisterUserRequest $request)
    {
        return $this->RegisterService->register($request);
    }
}
