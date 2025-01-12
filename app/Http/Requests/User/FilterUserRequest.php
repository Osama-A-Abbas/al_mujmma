<?php
// namespace App\Http\Requests\User;
namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class FilterUserRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',

            // Correct the unique rule with ignore
            'email' => 'sometimes|email|max:255|unique:users,email,',

            // Correct the regex rule
            'phone' => ['sometimes', 'string', 'regex:/^[1-9]\d{11}$/'],

            'user_type_id' => 'sometimes|integer|exists:user_types,id',

           'status_id' => 'sometimes|integer|exists:statuses,id',

            'per_page' => 'sometimes|integer|min:1|max:100', // Pagination
        ];
    }

    /**
     * Custom messages for validation rules.
     */
    public function messages(): array
    {
        return [
          'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'A valid email address is required.',
            'email.unique' => 'This email is already registered.',

            'per_page.integer' => 'Per_page must be an integer.',
            'per_page.min' => 'Per_page must be at least 1.',
            'per_page.max' => 'Per_page must not exceed 100.',


            'status_id.in' => 'Invalid User status.',
            'status_id.exists' => 'The selected status is invalid.',
        ];
    }
}

