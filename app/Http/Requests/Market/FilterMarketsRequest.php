<?php

namespace App\Http\Requests\Market;

use Illuminate\Foundation\Http\FormRequest;

class FilterMarketsRequest extends FormRequest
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


            'market_name' => 'sometimes|string|max:255',

            'market_branch' => 'sometimes|string|max:255',

            'commercial_register_number' => [
                'sometimes',
                'digits:10',
                'regex:/^100\d{7}$/',  // The regex ensures that the number starts with 700, followed by 7 digits
            ],


            'number_of_collectors' => 'sometimes|integer|min:0|max:500',

            'per_page' => 'sometimes|integer|min:1|max:100',

        ];

    }


    public function messages(): array
    {
        return [

            'email.email' => 'A valid email address is required.',
            'email.unique' => 'This email is already registered.',

            'commercial_register_number.digits' => 'commercial_register_number digits must 10',
            'commercial_register_number.regex' => 'commercial_register_number must start with 100 and followed by 7 digits',

            'commercial_register_number.regex' => 'Identification number must start with 1 or 2 and be exactly 10 digits.',
            'commercial_register_number.unique' => 'Identification number must be unique.',

        ];
    }
}
