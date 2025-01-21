<?php

namespace App\Services\OrderSystem\OrderItem;

use App\Models\OrderSystem\OrderItem;
use App\Http\Resources\Order\OrderResource;

class ShowOrderItem
{
    public function showOrderItem(int $orderItemId)
    {
        try {
            $user = auth()->user();

            // Check if the order item exists
            $orderItem = OrderItem::findOrFail($orderItemId);

            // Admin can view any order item
            if ($user->isAdmin()) {
                return new OrderResource($orderItem);
            }

            // Customer can view only their own order items
            if ($user->isCustomer() && $orderItem->order->user_id === $user->id) {
                return new OrderResource($orderItem);
            }

            // Market can view order items related to their market
            if ($user->isMarket() && $orderItem->order->market_id === $user->market->id) {
                return new OrderResource($orderItem);
            }

            // If none of the conditions match, return unauthorized response
            throw new \RuntimeException('Unauthorized access to this order item.');

        } catch (\Exception $e) {
            throw new \RuntimeException('Order item not found: ' . $e->getMessage());
        }
    }
}
