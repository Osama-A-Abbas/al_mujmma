<?php

namespace App\Services\OrderSystem\Order;

use App\Models\OrderSystem\Order;
use App\Http\Resources\Order\OrderResource;

class ShowOrder
{
    public function showOrder(int $orderId)
    {
        try {
            $user = auth()->user();

            // Check if the order exists and apply access restrictions based on user role
            $order = Order::findOrFail($orderId);

            // Admin can view any order
            if ($user->isAdmin()) {
                return new OrderResource($order);
            }

            // Customer can view only their own orders
            if ($user->isCustomer() && $order->user_id === $user->id) {
                return new OrderResource($order);
            }

            // Market can view orders related to their market
            if ($user->isMarket() && $order->market_id === $user->market->id) {
                return new OrderResource($order);
            }

            // If none of the conditions match, return unauthorized response
            throw new \RuntimeException('Unauthorized access to this order.');

        } catch (\Exception $e) {
            throw new \RuntimeException('Order not found: ' . $e->getMessage());
        }
    }
}
