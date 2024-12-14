<?php
// App\Http\Requests\User\UpdateUserRequest;
namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
        //return true;
      // return auth()->user()->id === $this->route('user');  // Check if the logged-in user is the same as the user being updated

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',// "If the field exists in the request payload, it must be non-empty and meet the validation criteria."
            //'email' => 'sometimes|required|email|unique:users,email|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . auth()->id() . '|max:255',

            'phone' => 'sometimes|required|string|regex:/^[1-9]\d{11}$/',
            'password' => [
                'sometimes|required',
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


    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'A valid email address is required.',
            'email.unique' => 'This email is already registered.',

            'phone.regex' => 'Phone number must be in international format (e.g., 9661234567).',
            'password.regex' => 'Password must include at least one uppercase letter, one number, and one special character.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not exceed 24 characters.',
        ];
    }
}
