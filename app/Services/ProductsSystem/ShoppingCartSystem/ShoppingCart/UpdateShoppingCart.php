<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdateShoppingCart
{
    /**
     * Update the status of a shopping cart with role-based access control.
     *
     * @param int $shopping_cart_id
     * @param array $data
     * @return ShoppingCart|null
     */
    public function execute(int $shopping_cart_id, array $data): ?ShoppingCart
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
                return null; // Access denied for other roles
            }

            $shoppingCart->update($data);
            return $shoppingCart;

        } catch (ModelNotFoundException $e) {
            return null; // Cart not found
        }
    }
}
