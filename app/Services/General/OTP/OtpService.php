<?php
// App\Services\General\OTP\OtpService;
namespace App\Services\General\OTP;

use App\Jobs\Auth\SendOtpEmail;
use App\Models\User;
use Illuminate\Http\Request;

//create the functions you want to use in the controller here, then just call the functions from the controller
class OtpService
{

    public function generateOtp(): int
    {
        return random_int(1000, 9999); // Generate a secure random 4-digit OTP
    }

    public function generateOtpExpiry(): \DateTime
    {
        return now()->addMinutes(10); // OTP expires in 10 minutes
    }

    public function setOtpForUserWithoutSaving (User $user): User
    {
        $user->otp_generated = $this->generateOtp();
        $user->otp_expires_at = $this->generateOtpExpiry();
        //$user->save();  !!!generated otp is not saved here, remeber to save it when ever you call it!!!
        return $user;
    }

    public function generateAndSaveOtpForLogin(User $user): User
    {
        $user->otp_generated = $this->generateOtp();
        $user->otp_expires_at = $this->generateOtpExpiry();
        $user->save();
        SendOtpEmail::dispatch($user->email, $user->otp_generated);

        return $user;
    }
    public function verifyOtp(Request $request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json(['message' => 'User not found'], 404);
            }

            if (now()->greaterThan($user->otp_expires_at)) { // Check if OTP is expired
                return response()->json(['message' => 'OTP has expired'], 401);
            }

            if ($request->otp_entered != $user->otp_generated) {
                return response()->json(['message' => 'Invalid OTP'], 401);
            }

            // OTP is valid, generate token and return success response
            $token = $user->createToken('API Token')->plainTextToken;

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

    // public function verifyOtp(User $user, Request $request)
    // {

    //     if($request->otp_entered ==  $user->otp_generated && $user->email == $request->email){

    //         $token = $user->createToken('API Token')->plainTextToken;

    //         return response()->json([
    //             'message' => 'Login successful',
    //             'token' => $token,
    //             'user' => $user,
    //         ]);
    //     }else{
    //         return response()->json([
    //             'message' => 'Invalid OTP',
    //         ]);
    //     }
    // }
