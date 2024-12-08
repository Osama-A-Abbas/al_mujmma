<?php
// App\Http\Resources\User\UserOtpResource;
namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserOtpResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'message' => 'Please enter the OTP code sent to your email',
            'email'=>$this->email,
            'otp_generated'=>$this->otp_generated, //ONLY FOR TESTING, HIDE IT LATER
            'otp_expires_at'=>$this->otp_expires_at,
        ];
    }
}
