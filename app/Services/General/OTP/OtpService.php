<?php

namespace App\Services\General\OTP;

use App\Models\User;

//create the functions you want to use in the controller here, then just call the functions from the controller
class OtpService {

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
    public function verifyOtp(){}
}
