<?php

namespace App\Services\OrderSystem\OrderItem;

use App\Models\OrderSystem\OrderItem;
use App\Models\OrderSystem\Order;
use App\Http\Resources\Order\OrderResource;

class IndexOrderItems
{
    public function getAllOrderItems(array $filters, int $perPage)
    {
        $user = auth()->user(); // Get the authenticated user
        $query = OrderItem::query();

        // Role-based access control
        if ($user->isAdmin()) {
            // Admin can see everything, no restrictions
        } elseif ($user->isCustomer()) {
            // Customers can only see their own order items
            $query->whereHas('order', function($q) use ($user) {
                $q->where('user_id', $user->id); // Filter by the user's orders
            });
        } elseif ($user->isMarket()) {
            // Markets can only see order items related to their market
            if ($user->market) {
                $query->whereHas('order', function($q) use ($user) {
                    $q->where('market_id', $user->market->id); // Filter by the user's market orders
                });
            } else {
                // If the market doesn't exist, return an empty result
                return OrderResource::collection(collect([]));
            }
        } else {
            // Default case for unauthorized roles: return an empty result
            return OrderResource::collection(collect([]));
        }

        // Define filter handling logic
        $filterMappings = [
            'market_id' => '=',
            'status_id' => '=',
            'user_id' => '=',
            'amount' => '>=',
            'discount' => '>=',
            'description' => 'LIKE',
            'total_amount_min' => '>=',
            'total_amount_max' => '<=',
            'date_from' => '>=',
            'date_to' => '<=',
            'receiving_method' => '='
        ];

        // Apply filters to the OrderItems (and join Orders where necessary)
        foreach ($filters as $key => $value) {
            if ($value !== null && isset($filterMappings[$key])) {
                $operator = $filterMappings[$key];

                if ($key === 'description') {
                    $query->where('description', $operator, '%' . $value . '%');
                } elseif ($key === 'total_amount_min') {
                    $query->where('total_amount', $operator, $value);
                } elseif ($key === 'total_amount_max') {
                    $query->where('total_amount', $operator, $value);
                } elseif ($key === 'date_from') {
                    $query->where('created_at', $operator, $value); // Assuming order item creation date
                } elseif ($key === 'date_to') {
                    $query->where('created_at', $operator, $value);
                } else {
                    $query->where($key, $operator, $value);
                }
            }
        }

        // Paginate and return order items as a resource collection
        $orderItems = $query->paginate($perPage);

        return $orderItems;
    }
}
