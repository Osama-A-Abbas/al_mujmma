<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCartItem;
use Illuminate\Support\Facades\Auth;

class IndexShoppingCartItem
{
    public function execute(array $filters, int $perPage = 20)
    {
        $user = Auth::user();

        try {
            if ($user->isAdmin()) { // Admin
                return $this->adminIndex($filters, $perPage);
            } elseif ($user->isCustomer()) { // Regular User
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
     * Admin logic for fetching all shopping cart items with advanced filtering.
     */
    private function adminIndex(array $filters, int $perPage)
    {
        $query = ShoppingCartItem::query();

        foreach ($filters as $key => $value) {
            if (in_array($key, ['product_name', 'product_description', 'care_instructions', 'about'])) {
                $query->where($key, 'LIKE', '%' . $value . '%');
            } elseif ($value !== null) {
                $query->where($key, $value);
            }
        }

        return $query->paginate($perPage);
    }

    /**
     * User logic for fetching their own shopping cart items.
     */
    private function userIndex(array $filters, int $perPage, int $userId)
    {
        $query = ShoppingCartItem::query()
            ->whereHas('shoppingCart', function ($q) use ($userId) {
                $q->where('user_id', $userId); // Correctly filter by user_id in the shopping_carts table
            });

        foreach ($filters as $key => $value) {
            if (in_array($key, ['product_name', 'product_description', 'care_instructions', 'about'])) {
                $query->where($key, 'LIKE', '%' . $value . '%');
            } elseif ($value !== null) {
                // Handle cases where filters should be applied to shopping_carts
                if ($key === 'user_id') {
                    $query->whereHas('shoppingCart', function ($q) use ($value) {
                        $q->where('user_id', $value);
                    });
                } else {
                    $query->where($key, $value);
                }
            }
        }

        return $query->paginate($perPage);
    }
}
