<?php

namespace App\Http\Requests\OrderSystem\Order;

use Illuminate\Foundation\Http\FormRequest;

class FilterOrderRequest extends FormRequest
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
            'status_id' => 'sometimes|exists:statuses,id',
            'transaction_id' => 'sometimes|exists:transactions,id',
            'market_id' => 'sometimes|exists:markets,id',
            'address_id' => 'sometimes|exists:addresses,id',

            'payment_method_id' => 'sometimes|integer|in:3', //only 3 for now (3 == wallet)
            'receiving_method' => 'sometimes|string|in:self_pickup,delivery',
            'shopping_cart_id' => 'sometimes|exists:shopping_carts,id',

            'total_amount' => 'sometimes|numeric|min:0|max:1000000',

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
            'user_id.exists' => 'The selected user does not exist.',
            'status_id.exists' => 'The selected status is invalid.',
            'transaction_id.exists' => 'The selected transaction is invalid.',
            'market_id.exists' => 'The selected market does not exist.',
            'address_id.exists' => 'The selected address is invalid.',
            'payment_method_id.integer' => 'The payment method must be a valid integer.',
            'payment_method_id.in' => 'The selected payment method is not supported.',
            'receiving_method.in' => 'The receiving method must be either self-pickup or delivery.',
            'shopping_cart_id.exists' => 'The selected shopping cart is invalid.',
            'total_amount.numeric' => 'The total amount must be a numeric value.',
            'total_amount.min' => 'The total amount must be at least 0.',
            'total_amount.max' => 'The total amount must not exceed 1,000,000.',
        ];
    }
}
