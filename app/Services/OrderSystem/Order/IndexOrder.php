<?php

namespace App\Services\OrderSystem\Order;

use App\Models\OrderSystem\Order;
use App\Http\Resources\Order\OrderResource;


class IndexOrder
{
    public function getAllOrders(array $filters, int $perPage)
    {
        $user = auth()->user(); // Get the authenticated user
        $query = Order::query();

        // Role-based access control
        if ($user->isAdmin()) {
            // Admin can see everything, no restrictions
        } elseif ($user->isCustomer()) {
            // Customers can only see their own orders
            $query->where('user_id', $user->id);
        } elseif ($user->isMarket()) {
            // Markets can only see orders related to their market
            if ($user->market) {
                $query->where('market_id', $user->market->id);
            } else {
                // If the market doesn't exist, return an empty result
                return OrderResource::collection(collect([]));
            }
        } elseif ($user->isCollector()) {
            $query->where('market_id', $user->collector->market_id);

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

        // Apply filters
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
                    $query->where('created_at', $operator, $value); // Assuming order creation date
                } elseif ($key === 'date_to') {
                    $query->where('created_at', $operator, $value);
                } else {
                    $query->where($key, $operator, $value);
                }
            }
        }

        // Paginate and return orders as a resource collection
        $orders = $query->paginate($perPage);

        return OrderResource::collection($orders);
    }
}
// class IndexOrder
// {
//     public function getAllOrders(array $filters, int $perPage)
//     {
//         $user = auth()->user();

//         $query = Order::query();

//         // Restrict query for non-admin users
//         if ($user->user_type_id != 4) {
//             $query->where('user_id', $user->id);
//         }

//         // Define filter handling logic
//         $filterMappings = [
//             'market_id' => '=',
//             'status_id' => '=',
//             'order_date' => '=',
//             'user_id' => '=',
//             'amount' => '>=',
//             'discount' => '>=',
//             'description' => 'LIKE',
//             'total_amount_min' => '>=',
//             'total_amount_max' => '<=',
//             'date_from' => '>=',
//             'date_to' => '<=',
//             'receiving_method' => '='
//         ];

//         foreach ($filters as $key => $value) {
//             if ($value !== null && isset($filterMappings[$key])) {
//                 $operator = $filterMappings[$key];

//                 if ($key === 'description') {
//                     $query->where($key, $operator, '%' . $value . '%');
//                 } elseif ($key === 'total_amount_min') {
//                     $query->where('total_amount', $operator, $value);
//                 } elseif ($key === 'total_amount_max') {
//                     $query->where('total_amount', $operator, $value);
//                 } elseif ($key === 'date_from') {
//                     //order date was deleted
//                     $query->where('order_date', $operator, $value);
//                 } elseif ($key === 'date_to') {
//                     $query->where('order_date', $operator, $value);
//                 } else {
//                     $query->where($key, $operator, $value);
//                 }
//             }
//         }

//         // Paginate and return orders as a resource collection
//         $orders = $query->paginate($perPage);

//         return OrderResource::collection($orders);
//     }
// }
