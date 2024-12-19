<?php

namespace App\Http\Requests\Market;

use Illuminate\Foundation\Http\FormRequest;

class MarketUpdateRequest extends FormRequest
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

            'market_name' => 'sometimes|string|max:255',

            'market_branch' => 'sometimes|string|max:255',

            'commercial_register_number' => [
                'sometimes',
                'digits:10',
                'unique:markets,commercial_register_number',
                'regex:/^700\d{7}$/',  // The regex ensures that the number starts with 700, followed by 7 digits
            ],

            'commercial_register_document' => 'sometimes|file|mimes:pdf,jpg,jpeg,png|max:2048',

            'market_logo' => 'sometimes|file|mimes:jpeg,png,jpg,gif,svg|max:2048',

            'number_of_collectors' => 'sometimes|nullable|integer|min:0|max:500',


        ];
    }
}
