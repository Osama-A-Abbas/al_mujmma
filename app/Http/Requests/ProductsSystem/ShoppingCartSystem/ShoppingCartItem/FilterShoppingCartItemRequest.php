<?php
//Author: Osama Abbas

namespace App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use Illuminate\Foundation\Http\FormRequest;

class FilterShoppingCartItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     return true;
    // }
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isCustomer());
    }


    public function rules(): array
    {
        return [
            'shopping_cart_id' => 'required|integer|exists:shopping_carts,id',
            'product_item_id' => 'sometimes|integer|exists:product_items,id',
            'status_id' => 'sometimes|integer|exists:statuses,id',
            'user_id' => 'sometimes|integer|exists:users,id',
            'quantity' => 'sometimes|integer|min:1|max:' . config('constants.max_quantity'),
            'per_page' => 'sometimes|integer|min:1|max:' . config('constants.max_per_page'),
        ];
    }


    /**
     * Custom messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'shopping_cart_id.required' => 'The shopping cart ID is required.',
            'user_id.exists' => 'Input valid user ID.',
            'shopping_cart_id.exists' => 'The selected shopping cart does not exist.',
            'product_item_id.exists' => 'The selected product item does not exist.',
            'quantity.required' => 'The quantity is required.',
            'quantity.min' => 'The quantity must be at least 1.',
            'quantity.max' => 'The quantity may not exceed ' . config('constants.max_quantity') . '.',
            'per_page.integer' => 'The per-page value must be a valid integer.',
            'per_page.min' => 'The per-page value must be at least 1.',
            'per_page.max' => 'The per-page value may not exceed ' . config('constants.max_per_page') . '.',
        ];
    }
}

