<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowShoppingCartItem
{
    public function execute(int $shopping_cart_item_id): ?ShoppingCartItem
    {
        $user = auth()->user();

        try {
            // Fetch the shopping cart item if it belongs to the user's shopping cart
            $shoppingCartItem = ShoppingCartItem::where('id', $shopping_cart_item_id)
                ->whereHas('shoppingCart', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->firstOrFail();

            return $shoppingCartItem; // Return the model instance

        } catch (ModelNotFoundException $e) {
            // If the item is not found, return null
            return null;
        }
    }
}
