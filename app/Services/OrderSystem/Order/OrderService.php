<?php

namespace App\Services\OrderSystem\Order;

use App\Models\OrderSystem\Order;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function cancelOrder(int $orderId)
    {
        try {
            $user = auth()->user();

            // Get the order
            $order = Order::findOrFail($orderId);

            // Check if the user has permission to cancel this order
            if ($user->isAdmin()) {
                // Admin can cancel any order
            } elseif ($user->isCustomer() && $order->user_id === $user->id) {
                // Customer can cancel only their own orders
            } elseif ($user->isMarket() && $order->market_id === $user->market->id) {
                // Market can cancel orders related to their market
            } else {
                throw new \RuntimeException('Unauthorized access to cancel this order.');
            }

            // Update the order status to 'canceled'
            $order->update(['status_id' => 20]); // status_id for canceled

            // Optionally, update each order item status to 'canceled' as well
            foreach ($order->orderItems as $orderItem) {
                $orderItem->update(['status_id' => 20]);
            }

           // return new OrderResource($order);
            return $order;
        } catch (\Exception $e) {
            throw new \RuntimeException('Order cancellation failed: ' . $e->getMessage());
        }
    }
}
