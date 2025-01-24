<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use Illuminate\Support\Facades\Auth;

class IndexShoppingCart
{
    public function execute(array $filters, int $perPage = 20)
    {
        $user = Auth::user();

        try {
            if ($user->isAdmin()) {
                return $this->adminIndex($filters, $perPage);
            } elseif ($user->isCustomer()) {
                return $this->userIndex($filters, $perPage, $user->id);
            } else {
                throw new \RuntimeException('Unauthorized access.', 403);
            }
        } catch (\Illuminate\Database\QueryException $e) {
            throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Admin logic for fetching all shopping carts with filters.
     */
    private function adminIndex(array $filters, int $perPage)
    {
        // Load related models to prevent N+1 queries.
        $query = ShoppingCart::with([
            'market', 'shoppingCartItems.productItem.productItemImage',
            'shoppingCartItems.productItem.product',
            'shoppingCartItems.productItem.product.productCategory',
            'shoppingCartItems.productItem.product.brand',
            'shoppingCartItems.productItem.productImages'
        ]);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $query->where($key, $value);
            }
        }

        return $query->paginate($perPage);
    }

    /**
     * User logic for fetching their own shopping carts with filters.
     */
    private function userIndex(array $filters, int $perPage, int $userId)
    {
        // Load related models for user's own shopping carts.
        $query = ShoppingCart::with([
            'shoppingCartItems.productItem.images',
            'shoppingCartItems.productItem.product',
            'shoppingCartItems.productItem.product.productCategory',
            'shoppingCartItems.productItem.product.brand',
            'shoppingCartItems.productItem.images'
        ])
        ->where('user_id', $userId);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $query->where($key, $value);
            }
        }

        return $query->paginate($perPage);
    }
}
