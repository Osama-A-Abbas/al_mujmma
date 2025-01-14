<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeleteShoppingCartItem
{
    public function execute(int $shopping_cart_item_id): bool
    {
        $user = auth()->user();

        try {
            // Find the shopping cart item if it belongs to the user's shopping cart
            $shoppingCartItem = ShoppingCartItem::where('id', $shopping_cart_item_id)
                ->whereHas('shoppingCart', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->firstOrFail();

            // Delete the shopping cart item
            $shoppingCartItem->delete();

            return true;

        } catch (ModelNotFoundException $e) {
            // If the item is not found, return false
            return false;
        }
    }
}
