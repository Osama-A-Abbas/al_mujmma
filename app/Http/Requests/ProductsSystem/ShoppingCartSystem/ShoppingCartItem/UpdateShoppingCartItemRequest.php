<?php
// Author: Osama Abbas

namespace App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShoppingCartItemRequest extends FormRequest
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
            'status_id' => 'required|integer|in:10,11,12', // Required: Status must exist in the statuses table.
            'quantity' => 'required|integer|min:1|max:30', // Required: Min is 1, max is 10,000.
        ];
    }

    /**
     * Custom messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'status_id.required' => 'The status is required.',
            'status_id.in' => 'The selected status is invalid.',
            'quantity.required' => 'The quantity is required.',
            'quantity.integer' => 'The quantity must be an integer.',
            'quantity.min' => 'The quantity must be at least 1.',
            'quantity.max' => 'The quantity may not be greater than 10,000.',
        ];
    }
}
