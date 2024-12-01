<?php

namespace App\Http\Controllers\MyAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Services\General\Auth\RegisterService;

class RegisterController extends Controller
{

    protected $RegisterService;

     // RegisterController constructor.
    public function __construct(RegisterService $RegisterService)
    {
        $this->RegisterService = $RegisterService;
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(RegisterUserRequest $request)
    {
        return $this->RegisterService->register($request);
    }
}
