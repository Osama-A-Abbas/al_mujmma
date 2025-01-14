<?php
//Author: Osama Abbas

namespace App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCart;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShoppingCartRequest extends FormRequest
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
            'status_id' => 'sometimes|integer|in:7,8,9', // open, closed, abandoned
        ];
    }

    /**
     * Custom messages for validation rules.
     */
    public function messages(): array
    {
        return [
            // status_id
            'status_id.integer' => 'The status_id must be a valid integer.',
            'stock_quantity.in' => 'The status_id for the shopping cart must be 7,8, or 9 (open, closed, abandoned).',
        ];
    }
}
