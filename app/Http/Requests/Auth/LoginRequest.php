<?php
// App/Http/Requests/Auth/LoginRequest
namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
class LoginRequest extends FormRequest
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
            'password' => [
                'required',
                'string',
                'min:8',
                'max:24',
                'regex:/[A-Z]/',       // Uppercase
                'regex:/[a-z]/',       // Lowercase
                'regex:/[0-9]/',       // Number
                'regex:/[@$!%*?&#]/',  // Special char
            ],
        ];
    }



/**
 * Returns an array of custom error messages for the validation rules.
 * The keys represent the validation rule and attribute, while the values
 * are the respective error messages.
 */
    public function messages(): array
    {
        return [
            'email.required' => 'Email is required for registration.',
            'email.email' => 'A valid email address is required.',
            'email.exists' => 'The email must be registered first to Login.',
            'password.regex' => 'Password must include at least one uppercase letter, one number, and one special character.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not exceed 24 characters.',
        ];
    }
}
