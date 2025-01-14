<?php

namespace App\Services\ProductsSystem\ShoppingCartSystem\ShoppingCart;

use App\Models\ProductsSystem\ShoppingCartSystem\ShoppingCart;
use Illuminate\Support\Facades\Auth;

class IndexShoppingCart
{
    public function execute(array $filters, int $perPage = 20)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminIndex($filters, $perPage);
        } elseif ($user->isCustomer()) {
            return $this->userIndex($filters, $perPage, $user->id);
        } else {
            throw new \RuntimeException('Unauthorized access.', 403);
        }
    }

    private function adminIndex(array $filters, int $perPage)
    {
        $query = ShoppingCart::query();

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $query->where($key, $value);
            }
        }

        return $query->paginate($perPage);
    }

    private function userIndex(array $filters, int $perPage, int $userId)
    {
        $query = ShoppingCart::where('user_id', $userId);

        foreach ($filters as $key => $value) {
            if ($value !== null) {
                $query->where($key, $value);
            }
        }

        return $query->paginate($perPage);
    }
}
