<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email', 'max:255'],
            'otp_entered' => ['required', 'numeric', 'digits:4'],
        ];
    }



public function messages(): array
    {
        return [
            'email.required' => 'Email is required for registration.',
            'email.email' => 'A valid email address is required.',
            'email.exists' => 'The email must be registered first to Login.',
            'otp_entered.required' => 'OTP is required.',
            'otp_entered.numeric' => 'OTP must be numeric.',
            'otp_entered.digits' => 'OTP must be 4 digits.',
        ];
    }
}
