<?php

namespace App\Http\Requests\OrderSystem\OrderItem;

use Illuminate\Foundation\Http\FormRequest;

class OrderItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // Allow only authenticated customers to make this request.
        return auth()->check() && auth()->user()->isCustomer();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'address_id' => 'required|exists:addresses,id',
            'payment_method_id' => 'required|integer|in:3', // Only wallet (3) is accepted.
            'receiving_method' => 'required|string|in:self_pickup,delivery',
            'shopping_cart_id' => 'required|exists:shopping_carts,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'address_id.required' => 'Address ID is required.',
            'address_id.exists' => 'The selected address does not exist.',

            'payment_method_id.required' => 'Payment method ID is required.',
            'payment_method_id.integer' => 'Payment method ID must be a valid integer.',
            'payment_method_id.in' => 'Currently, only the wallet payment method (ID 3) is accepted.',

            'receiving_method.required' => 'Receiving method is required.',
            'receiving_method.string' => 'Receiving method must be a valid string.',
            'receiving_method.in' => 'Accepted receiving methods are: self_pickup or delivery.',

            'shopping_cart_id.required' => 'Shopping cart ID is required.',
            'shopping_cart_id.exists' => 'The selected shopping cart does not exist.',
        ];
    }
}
