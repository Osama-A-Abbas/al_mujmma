<?php

namespace App\Http\Requests\OrderSystem\OrderForCollector;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderForCollectorRequest extends FormRequest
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
            'status_id' => 'required|in:34,35,36,37',
        ];
    }

    /**
     * Get the custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status_id.required' => 'The status ID is required.',
            'status_id.in' => 'The status ID must be one of the following: 34, 35, 36, or 37.',
        ];
    }
}
