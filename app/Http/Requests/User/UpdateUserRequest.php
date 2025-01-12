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
        return auth()->check(); //be carful of this
        //return true;
       //return auth()->user()->id === $this->route('user');  // Check if the logged-in user is the same as the user being updated

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',

            // Correct the unique rule with ignore
            'email' => 'sometimes|email|max:255|unique:users,email,' . $this->user()->id,

            // Correct the regex rule
            'phone' => ['sometimes', 'string', 'regex:/^[1-9]\d{11}$/'],

            // Optional: Uncomment for password
            'password' => [
                'sometimes',
                'string',
                'min:8',
                'max:24',
                'regex:/[A-Z]/',       // Uppercase
                'regex:/[a-z]/',       // Lowercase
                'regex:/[0-9]/',       // Number
                'regex:/[@$!%*?&#]/',  // Special char
            ],
            'status_id' => 'sometimes|integer|exists:statuses,id',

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

            'status_id.in' => 'Invalid User status.',
            'status_id.exists' => 'The selected status is invalid.',
        ];
    }
}
