<?php
// Author: Osama Abbas

namespace App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\ProductsSystem\ProductSystem\ProductItem;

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
            'status_id' => 'required|integer|in:10,11,12', // Ensure status is valid.
            'quantity' => 'required|integer|min:1|max:30', // Allow up to 30 items per cart.
            'increment' => 'sometimes|boolean', // Increment flag (true/false)
            'decrement' => 'sometimes|boolean',
        ];
    }

    protected function withValidator($validator)
{
    $validator->after(function ($validator) {
        // Fetch the shopping cart item being updated
        $shoppingCartItemId = $this->route('shopping_cart_item'); // Assuming 'shopping_cart_item' is a route parameter
        $shoppingCartItem = \App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem::find($shoppingCartItemId);

        if ($shoppingCartItem) {
            $productItem = $shoppingCartItem->productItem; // Assuming ShoppingCartItem has a 'productItem' relation
            $currentQuantity = $shoppingCartItem->quantity;

            // New requested quantity
            $newQuantity = $this->input('quantity');

            if ($productItem && ($newQuantity > $productItem->stock_quantity)) {
                $validator->errors()->add('quantity', 'The total quantity exceeds the available stock.');
            }
        }

        // Ensure increment and decrement are not both true
        $increment = $this->input('increment');
        $decrement = $this->input('decrement');

        if ($increment && $decrement) {
            $validator->errors()->add('increment', 'Increment and decrement cannot both be true.');
        }
    });
}

//     protected function withValidator($validator)
// {
//     $validator->after(function ($validator) {
//         // Fetch the shopping cart item being updated
//         $shoppingCartItemId = $this->route('shopping_cart_item'); // Assuming 'shopping_cart_item' is a route parameter
//         $shoppingCartItem = \App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem::find($shoppingCartItemId);

//         if ($shoppingCartItem) {
//             $productItem = $shoppingCartItem->productItem; // Assuming ShoppingCartItem has a 'productItem' relation
//             $currentQuantity = $shoppingCartItem->quantity;

//             // New requested quantity (either replaces or adds to existing quantity based on your decision)
//             $newQuantity = $this->input('quantity');

//             if ($productItem && ($newQuantity > $productItem->stock_quantity)) {
//                 $validator->errors()->add('quantity', 'The total quantity exceeds the available stock.');
//             }
//         }
//     });
// }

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
            'quantity.max' => 'The quantity may not be greater than 30.',
            'increment.boolean' => 'The increment field must be true or false.', // Validation for increment field
        ];
    }
}
