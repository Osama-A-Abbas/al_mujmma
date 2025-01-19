<?php
// App\Services\General\OTP\OtpService;
namespace App\Services\General\OTP;

use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Jobs\Auth\SendOtpEmail;
use App\Models\OrderSystem\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; // Import Session

//create the functions you want to use in the controller here, then just call the functions from the controller
class OtpService
{

    public function generateOtp(): int
    {
        return random_int(1000, 9999); // Generate a secure random 4-digit OTP
    }

    /**
     * Set the OTP expiry time (default: 10 minutes).
     *
     * @return \DateTime
     */
    public function generateOtpExpiry(): \DateTime
    {
        return now()->addMinutes(5); // OTP expires in 10 minutes
    }

    public function generateOrderOtpExpiry(): \DateTime
    {
        return now()->addMinutes(1440); // OTP expires in 1440 minutes (1 day)
    }
    /**
     * Set OTP for user without saving it to the database.
     *
     * @param User $user
     * @return User
     */
    public function setOtpForUserWithoutSaving (User $user): User
    {
        $user->otp_generated = $this->generateOtp();
        $user->otp_expires_at = $this->generateOtpExpiry();
        //$user->save();  !!!generated otp is not saved here, remeber to save it when ever you call it!!!
        return $user;
    }

    public function setOrderRetrievalOtp (Order $order): Order
    {
        $order->retrieval_otp = $this->generateOtp();
        $order->retrieval_otp_expires_at = $this->generateOrderOtpExpiry();
        $order->save();  //!!!generated otp is not saved here, remeber to save it when ever you call it!!!
        return $order;
    }

    /**
     * Generate and save OTP for login, and dispatch email to the user.
     *
     * @param User $user
     * @return User
     */

    public function generateAndSaveOtpForLogin(User $user): User
    {
        $user->otp_generated = $this->generateOtp();
        $user->otp_expires_at = $this->generateOtpExpiry();
        $user->save();
        SendOtpEmail::dispatch($user->email, $user->otp_generated);

        return $user;
    }

     /**
     * Verify OTP entered by the user.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyOtp(VerifyOtpRequest $request) // check to remove OTP after verifying
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json(['message' => 'User not found'], 404); // i have tested this and i give a wrong emali and the result is {"Laravel": "11.34.2"} 200K
            }

            if (now()->greaterThan($user->otp_expires_at)) { // Check if OTP is expired
                return response()->json(['message' => 'OTP has expired'], 422); // 422 for expired OTP
            }

            if ($request->otp_entered != $user->otp_generated) {
                return response()->json(['message' => 'Invalid OTP'], 401); // 401 for invalid OTP
            }

            // Revoke all existing tokens
            $user->tokens()->delete(); // this line solves the multiple token issue

            // OTP is valid, generate token and return success response
            $token = $user->createToken('API Token')->plainTextToken;

                // Start session and store user data
                // Session::put('user_id', $user->id); // Storing the user ID
                // Session::put('user_type_id', $user->user_type_id); // Storing the user_type_id or other necessary data if applicable
                //Log::info('Configuring rate limiter...');

            if ($user->isMarket()){
                $market = $user->market;
                return response()->json([
                    'message' => 'Login successful',
                    'token' => $token,
                    'user' => $user,
                ]);
            }

            if ($user->isCollector()){
                $collector = $user->collector;
                return response()->json([
                    'message' => 'Login successful',
                    'token' => $token,
                    'user' => $user,
                ]);
            }

            return response()->json([
                'message' => 'Login successful',
                'token' => $token,
                'user' => $user,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }
}
