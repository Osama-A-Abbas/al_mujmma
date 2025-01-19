<?php

namespace App\Http\Requests\OrderSystem\Order;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // If you need to add some authorization logic, do it here.
        // For now, we will allow all requests.
        return auth()->check() && (auth()->user()->isCustomer());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            //'market_id' => 'required|exists:markets,id',

            'address_id' => 'required|exists:addresses,id',

            // 'payment_method_id' => 'required|exists:payment_methods,id',
            'payment_method_id' => 'required|integer|in:3', //only 3 for now (3 == wallet)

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
           // 'market_id.required' => 'Market ID is required.',
            'address_id.required' => 'Address ID is required.',
            'payment_method_id.required' => 'Payment method ID is required.',
            'receiving_method.required' => 'Delivery method is required.',
            'shopping_cart_id.required' => 'Shopping cart ID is required.',

            //'market_id.exists' => 'The selected market does not exist.',
            'address_id.exists' => 'The selected address does not exist.',
            'shopping_cart_id.exists' => 'The selected shopping cart does not exist.',

            'payment_method_id.in' => 'Sorry, the current accepted payment method is wallet (3) only',
            'payment_method_id.integer' => 'Payment method ID must be a valid integer.',

            'receiving_method.string' => 'Delivery method is required.',
            'receiving_method.string' => 'Delivery method is required.',
            'receiving_method.in' => 'Accepted delivery methods are: self_pickup or delivery',

        ];
    }
}
