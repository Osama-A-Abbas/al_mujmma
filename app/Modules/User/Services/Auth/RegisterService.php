<?php

namespace App\Modules\User\Services\Auth;

use App\Http\Requests\Auth\RegisterUserRequest;
use App\Jobs\SendOtpEmail;
use App\Modules\General\Actions\OtpService;
use App\Modules\User\Actions\CreateRegisteredUser;
use Exception;
use Illuminate\Support\Facades\DB;

class RegisterService
{

    protected $createRegisteredUser;
    protected $hasher;
    protected $otpService;
    public function __construct(CreateRegisteredUser $createRegisteredUser, OtpService $otpService)
    {
        $this->createRegisteredUser = $createRegisteredUser; //ACTION CLASS
        $this->otpService = $otpService;
    }
    public function register(RegisterUserRequest $request)
    {
        try {

            // Start a database transaction to ensure atomicity
            DB::beginTransaction();

            //Create a new registered user
            $user = $this->createRegisteredUser->execute($request);

            // Generate OTP and set expiration time using OtpService class
            $this->otpService->setOtpForUser($user);

            // save the user to the database
            if (!$user->save()) {
                throw new Exception('Failed to save user.');
            }


            // Handle additional info for different user types
            // if ($request->user_type_id == 2) {
            //     $this->handleCollectorAdditionalInfo($user, $request);
            // } elseif ($request->user_type_id == 3) {
            //     $this->handleMarketAdditionalInfo($user, $request);
            // }


            // Commit the transaction after user is successfully created
             DB::commit();

        } catch (\Exception $e) {
        }
    }
}
