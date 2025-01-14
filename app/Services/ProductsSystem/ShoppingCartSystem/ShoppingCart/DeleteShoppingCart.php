<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeleteShoppingCart
{
    /**
     * Deletes a shopping cart with role-based access control.
     *
     * @param int $shopping_cart_id
     * @return bool
     */
    public function execute(int $shopping_cart_id): bool
    {
        $user = auth()->user();

        try {
            if ($user->isCustomer()) {
                $shoppingCart = ShoppingCart::where('user_id', $user->id)
                                            ->where('id', $shopping_cart_id)
                                            ->firstOrFail();
            } elseif ($user->isAdmin()) {
                $shoppingCart = ShoppingCart::findOrFail($shopping_cart_id);
            } else {
                return false; // Access denied for other roles
            }

            $shoppingCart->delete();
            return true;

        } catch (ModelNotFoundException $e) {
            return false; // Cart not found
        }
    }
}
