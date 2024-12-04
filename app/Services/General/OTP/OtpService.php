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

    public function setOtpForUser(User $user): User
    {
        $user->otp_generated = $this->generateOtp();
        $user->otp_expires_at = $this->generateOtpExpiry();
        //$user->save();  !!!generated otp is not saved here, remeber to save it when ever you call it!!!
        return $user;
    }

    public function setLogInOtp(User $user): User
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
            $request->validate([
                'email' => 'required|email',
                'otp_entered' => 'required|numeric',
            ]);

            $user = User::where('email', $request->email)->first();

            //$user->otp_entered = intval($request->otp_entered);
            $user->otp_entered = $request->otp_entered;

            //$userOtp = $user->otp_generated;
            $user->save();

            if ($request->otp_entered == $user->otp_generated) {
                $token = $user->createToken('API Token')->plainTextToken;

                return response()->json([
                    'message' => 'Login successful',
                    'token' => $token,
                    'user' => $user,
                ]);
            } else {
                return response()->json([
                    'message' => 'Invalid or expired OTP',
                    'otp_generated' => $user->otp_generated,
                    'otp_entered' => $user->otp_entered
                ], 401);
            }
        } catch (\Throwable $th) {
            // Catch other errors
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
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
