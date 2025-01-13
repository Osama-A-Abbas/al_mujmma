<?php
//Author: Osama Abbas

namespace App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use App\Models\ProductsSystem\ProductSystem\ProductItem;
use Illuminate\Foundation\Http\FormRequest;

class CreateShoppingCartItemRequest extends FormRequest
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
            'product_item_id' => [
                'required',
                'integer',
                'exists:product_items,id',
                function ($attribute, $value, $fail) {
                    $productItem = ProductItem::find($value);
                    if ($productItem && request('quantity') > $productItem->stock_quantity) {
                        $fail("Requested quantity exceeds available stock ({$productItem->stock_quantity}).");
                    }
                },
            ],
            'quantity' => 'required|integer|min:1|max:30', // Restrict single addition to 30
        ];
    }


    /**
     * Custom messages for validation rules.
     */
    public function messages(): array
    {
        return [

        ];
    }
}
