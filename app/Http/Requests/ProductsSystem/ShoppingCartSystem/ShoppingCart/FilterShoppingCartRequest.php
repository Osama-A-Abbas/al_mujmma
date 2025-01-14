<?php
// Author: Osama Abbas

namespace App\Http\Requests\ProductsSystem\ShoppingCartSystem\ShoppingCart;

use Illuminate\Foundation\Http\FormRequest;

class FilterShoppingCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isCustomer());
    }

    public function rules(): array
    {
        return [
            'user_id' => 'sometimes|integer|exists:users,id',
            'market_id' => 'sometimes|integer|exists:markets,id',
            'status_id' => 'sometimes|integer|in:7,8,9', // open, closed, abandoned
            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.exists' => 'The specified user does not exist.',
            'market_id.exists' => 'The specified market does not exist.',
            'status_id.in' => 'The status must be one of 7, 8, or 9 (open, closed, abandoned).',
        ];
    }
}
