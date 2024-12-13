<?php

namespace App\Services\General\Auth;

use App\Http\Requests\Auth\RegisterUserRequest;
use App\Services\User\CreateUser;
use App\Services\Collector\CreateCollector;
use App\Services\Market\CreateMarket;

use App\Services\General\OTP\OtpService;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RegisterService
{

    protected $createUser;
    protected $createCollector;
    protected $createMarket;
    protected $otpService;

    /**
     * Constructor
     *
     * @param CreateUser $createUser
     * @param OtpService $otpService
     * @param CreateCollector $createCollector
     * @param CreateMarket $createMarket
     *
     * @return void
     */
    public function __construct(CreateUser $createUser, OtpService $otpService, CreateCollector $createCollector, CreateMarket $createMarket)
    {
        $this->createUser = $createUser; //ACTION CLASS
        $this->createCollector = $createCollector;
        $this->createMarket = $createMarket;
        $this->otpService = $otpService;
    }


    /**
     * Register a new user and handle additional registration information based on user type.
     *
     * This function manages the registration process by creating a new user,
     * generating an OTP, and handling specific information for collectors and markets.
     * It ensures atomicity by using a database transaction.
     *
     * @param RegisterUserRequest $request The request containing the registration data.
     * @return \Illuminate\Http\JsonResponse The response indicating success or failure of the registration process.
     *
     * @throws \Exception If there is an error during the registration process.
     */
    public function register(RegisterUserRequest $request)
    {
        try {

            // Start a database transaction to ensure atomicity
             DB::beginTransaction();

            //Create a new registered user
            $user = $this->createUser->execute($request);

            // Generate OTP and set expiration time using OtpService class
            $this->otpService->setOtpForUserWithoutSaving($user);

            if (!$user->save()) {
                throw new Exception('Failed to save user');
            }

            // Handle additional Registration info for different user types
            if ($request->user_type_id == 2) { // collector registration
                $this->createCollector->execute($user, $request);
            }
            if ($request->user_type_id == 3) { // market registration
                $this->createMarket->execute($user, $request);
            }



           DB::commit();
            // Commit the transaction after user is successfully created

            //Respond with sucess message, return a json response
            return response()->json([
                'message' => 'Account created successfully. Please check your email for the OTP.',
                'user' => $user,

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
