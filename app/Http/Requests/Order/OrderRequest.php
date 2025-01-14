<?php

namespace App\Http\Requests\Order;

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
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'market_id' => 'required|exists:markets,id',
            'status_id' => 'nullable|exists:statuses,id',
            'address_id' => 'required|exists:addresses,id',
            'transaction_id' => 'nullable|exists:transactions,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'order_date' => 'nullable|date',
            'total_amount' => 'required|numeric|min:0',
            'delivery_method' => 'required|in:self-pickup,delivery',
            'retrieval_otp' => 'nullable|string',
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
            'status_id.exists' => 'The selected order status is invalid.',
            'address_id.exists' => 'The selected address is invalid.',
            'transaction_id.exists' => 'The selected transaction is invalid.',
            'payment_method_id.exists' => 'The selected payment method is invalid.',
            'order_date.required' => 'Order date is required.',
            'order_date.date' => 'The order date must be a valid date.',
            'total_amount.required' => 'Total amount is required.',
            'total_amount.numeric' => 'The total amount must be a number.',
            'total_amount.min' => 'The total amount must be greater than or equal to 0.',
            'delivery_method.required' => 'Delivery method is required.',
            'delivery_method.in' => 'The delivery method must be either "self-pickup" or "delivery".',
            'retrieval_otp.string' => 'The retrieval OTP must be a string.',
        ];
    }

        /**
     * Get the custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'user_id' => 'User ID',
            'market_id' => 'Market ID',
            'status_id' => 'Order Status',
            'address_id' => 'Delivery Address',
            'payment_method_id' => 'Payment Method',
            'order_date' => 'Order Date',
            'total_amount' => 'Total Amount',
            'delivery_method' => 'Delivery Method',
            'retrieval_otp' => 'OTP for Retrieval',
        ];
    }
}
