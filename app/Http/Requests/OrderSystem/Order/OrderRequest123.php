<?php

namespace App\Http\Requests\Order;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest123 extends FormRequest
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
            //'user_id' => 'required|exists:markets,id',
            'market_id' => 'required|exists:markets,id',
            //'status_id' => 'nullable|exists:statuses,id',
            'address_id' => 'required|exists:addresses,id',
            //'transaction_id' => 'nullable|exists:transactions,id',
            'payment_method_id' => 'required|exists:payment_methods,id',//3 for now
            //'order_date' => 'nullable|date',

            'receiving_method' => 'required|string|in:self_pickup,delivery',

            'shopping_cart_id' => 'required|exists:shopping_carts,id',

            // 'market_has_collector' => 'required|boolean',
            // 'self_pickup_requires_collector' => 'required|boolean',
            // 'delivery_requires_collection' => 'required|boolean',

            //'total_amount' => 'required|numeric|min:0',
            //'retrieval_otp' => 'nullable|string',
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
            'market_id.required' => 'Market ID is required.',
            // 'status_id.exists' => 'The selected order status is invalid.',
            // 'address_id.exists' => 'The selected address is invalid.',
            // 'transaction_id.exists' => 'The selected transaction is invalid.',
            'payment_method_id.exists' => 'The selected payment method is invalid.',
           // 'order_date.required' => 'Order date is required.',
           // 'order_date.date' => 'The order date must be a valid date.',
            //'total_amount.required' => 'Total amount is required.',
           // 'total_amount.numeric' => 'The total amount must be a number.',
          //  'total_amount.min' => 'The total amount must be greater than or equal to 0.',
           // 'receiving_method.required' => 'Delivery method is required.',
          //  'receiving_method.in' => 'The delivery method must be either "self_pickup" or "delivery".',
            //'retrieval_otp.string' => 'The retrieval OTP must be a string.',
        ];
    }

        /**
     * Get the custom attributes for validator errors.
     *
     * @return array
     */
    // public function attributes()
    // {
    //     return [
    //         'user_id' => 'User ID',
    //         'market_id' => 'Market ID',
    //         'status_id' => 'Order Status',
    //         'address_id' => 'Delivery Address',
    //         'payment_method_id' => 'Payment Method',
    //         'order_date' => 'Order Date',
    //         'total_amount' => 'Total Amount',
    //         'receiving_method' => 'Delivery Method',
    //         'retrieval_otp' => 'OTP for Retrieval',
    //     ];
    // }
}
