<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Http\Resources\OrderResource;

class IndexOrder
{
    public function getAllOrders(array $filters, int $perPage)
    {
        $query = Order::query();

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['market_id'])) {
            $query->where('market_id', $filters['market_id']);
        }

        if (isset($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('order_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('order_date', '<=', $filters['date_to']);
        }

        if (isset($filters['total_amount_min'])) {
            $query->where('total_amount', '>=', $filters['total_amount_min']);
        }

        if (isset($filters['total_amount_max'])) {
            $query->where('total_amount', '<=', $filters['total_amount_max']);
        }

        if (isset($filters['delivery_method'])) {
            $query->where('delivery_method', $filters['delivery_method']);
        }

        $orders = $query->paginate($perPage);

        // Return paginated orders as a resource collection
        return OrderResource::collection($orders);
    }
}
