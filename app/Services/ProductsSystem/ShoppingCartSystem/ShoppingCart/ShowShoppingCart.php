<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowShoppingCart
{
    /**
     * Retrieve a shopping cart by ID with role-based access control.
     *
     * @param int $shopping_cart_id
     * @return ShoppingCart|null
     */
    public function execute(int $shopping_cart_id): ?ShoppingCart
    {
        $user = auth()->user();

        try {
            // Check if user is a regular customer
            if ($user->isCustomer()) {
                return ShoppingCart::where('user_id', $user->id)
                                   ->where('id', $shopping_cart_id)
                                   ->firstOrFail();
            }

            // Check if user is an admin
            if ($user->isAdmin()) {
                return ShoppingCart::findOrFail($shopping_cart_id);
            }

            // Optionally handle other roles if needed
            return null;
        } catch (ModelNotFoundException $e) {
            // Return null if shopping cart is not found
            return null;
        }
    }
}
