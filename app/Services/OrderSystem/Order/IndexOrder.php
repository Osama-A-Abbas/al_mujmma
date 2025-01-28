<?php

namespace App\Services\OrderSystem\Order;

use App\Models\OrderSystem\Order;
use App\Http\Resources\Order\OrderResource;

class IndexOrder
{
    public function getAllOrders(array $filters, int $perPage = 20)
    {
        $user = auth()->user(); // Get the authenticated user

        // Initialize the query
        $query = Order::query()->with(['orderItems', 'address']);

        // Apply role-based access control
        $this->applyRoleBasedAccess($query, $user);

        // Apply filters
        $this->applyFilters($query, $filters);

        // Paginate and return orders as a resource collection
        $orders = $query->paginate($perPage);

        //return OrderResource::collection($orders);
        return $orders;
    }

    /**
     * Apply role-based access control to the query.
     */
    private function applyRoleBasedAccess($query, $user)
    {
        if ($user->isAdmin()) {
            // Admin has no restrictions
            return;
        }

        if ($user->isCustomer()) {
            // Customers can only view their own orders
            $query->where('user_id', $user->id);
        } elseif ($user->isMarket()) {
            // Markets can only view orders related to their market
            if ($user->market) {
                $query->where('market_id', $user->market->id);
            } else {
                // Return empty results for markets without an associated market
                throw new \RuntimeException('No associated market found for the user.', 404);
            }
        } elseif () {
            // Collectors can only view orders related to their market
            if ($user->isCollector()) {
                if ($user->collector) {
                    $query->where('market_id', $user->collector->market_id);
                } else {
                    // Return empty results for collectors without an associated market
                    throw new \RuntimeException('No  Orders found for the associated market  for the collector.', 404);
                }
            }
        }
        else {
            // Restrict access for unauthorized roles
            throw new \RuntimeException('Unauthorized access.', 403);
        }
    }

    /**
     * Apply filters to the query.
     */
    private function applyFilters($query, array $filters)
    {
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

        foreach ($filters as $key => $value) {
            if ($value !== null && isset($filterMappings[$key])) {
                $operator = $filterMappings[$key];

                if ($key === 'description') {
                    $query->where($key, $operator, '%' . $value . '%');
                } elseif ($key === 'total_amount_min') {
                    $query->where('total_amount', $operator, $value);
                } elseif ($key === 'total_amount_max') {
                    $query->where('total_amount', $operator, $value);
                } elseif ($key === 'date_from') {
                    $query->where('created_at', $operator, $value);
                } elseif ($key === 'date_to') {
                    $query->where('created_at', $operator, $value);
                } else {
                    $query->where($key, $operator, $value);
                }
            }
        }
    }
}
