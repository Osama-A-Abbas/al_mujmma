<?php

namespace App\Modules\User\Services\Auth;

use App\Http\Requests\Auth\RegisterUserRequest;
use App\Jobs\SendOtpEmail;
use App\Modules\General\Services\OtpService;
use App\Modules\User\Actions\CreateRegisteredUser;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

            //Respond with sucess message, return a json response
            return response()->json([
                'message' => 'Account created successfully. Please check your email for the OTP.',
                'user' => $user
            ], 201);

        } catch (\Exception $e) {

            // Rollback the transaction if an error occurs
            DB::rollBack();

            // Handle the error using the handleRegistrationError method
            return $this->handleRegistrationError($e);
        }
    }


 // Handle registration errors by logging the exception and returning an error response.
    private function handleRegistrationError(Exception $e)
    {
        //Log the error for debugging
        Log::error('Error creating user or sending OTP email: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
        // Respond with an error message
        return response()->json([
            'message' => 'Something went wrong while creating the account. Please try again later'
        ], 500); // 500 Internal Server Error
    }


}
