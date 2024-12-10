<?php
// App\Http\Requests\Auth\VerifyOtpRequest;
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
            'email.required' => 'The email field is required for OTP verification.',
            'email.email' => 'Please provide a valid email address.',
            'email.exists' => 'This email address is not registered. Please check or register first.',
            'otp_entered.required' => 'OTP is required to proceed with login.',
            'otp_entered.numeric' => 'OTP should be numeric.',
            'otp_entered.digits' => 'OTP must be exactly 4 digits.',
        ];
    }
}
