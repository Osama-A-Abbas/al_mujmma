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
            //'market_id' => 'required|exists:markets,id',

            'address_id' => 'required|exists:addresses,id',

            // 'payment_method_id' => 'required|exists:payment_methods,id',
            'payment_method_id' => 'required|integer|in:3', //only 3 for now (3 == wallet)

            'receiving_method' => 'required|string|in:self_pickup,delivery',

            'shopping_cart_id' => 'required|exists:shopping_carts,id',

        ];
    }
}
