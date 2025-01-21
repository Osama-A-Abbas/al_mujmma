<?php

namespace App\Http\Requests\OrderSystem\OrderItem;

use Illuminate\Foundation\Http\FormRequest;

class FilterOrderItemRequest extends FormRequest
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
            'user_id' => 'sometimes|exists:users,id',
            'market_id' => 'sometimes|exists:markets,id',
            'order_id' => 'sometimes|exists:orders,id',
            'product_item_id' => 'sometimes|exists:product_items,id',
            'status_id' => 'sometimes|exists:statuses,id',
            'quantity' => 'sometimes|integer|min:1|max:1000000',
            'unit_price' => 'sometimes|numeric|min:0|max:1000000',
            'total_price' => 'sometimes|numeric|min:0|max:1000000', //only 3 for now (3 == wallet)
            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.exists' => 'The specified user does not exist.',
            'market_id.exists' => 'The specified market does not exist.',
            'order_id.exists' => 'The specified order does not exist.',
            'product_item_id.exists' => 'The specified product item does not exist.',
            'status_id.exists' => 'The specified status is invalid.',
            'quantity.integer' => 'Quantity must be a valid integer.',
            'quantity.min' => 'Quantity must be at least 1.',
            'quantity.max' => 'Quantity must not exceed 1,000,000.',
            'unit_price.numeric' => 'Unit price must be a numeric value.',
            'unit_price.min' => 'Unit price must be at least 0.',
            'unit_price.max' => 'Unit price must not exceed 1,000,000.',
            'total_price.numeric' => 'Total price must be a numeric value.',
            'total_price.min' => 'Total price must be at least 0.',
            'total_price.max' => 'Total price must not exceed 1,000,000.',
            'per_page.integer' => 'Items per page must be a valid integer.',
            'per_page.min' => 'Items per page must be at least 1.',
            'per_page.max' => 'Items per page must not exceed 100.',
        ];
    }
}
