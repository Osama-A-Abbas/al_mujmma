<?php

namespace App\Services\OrderSystem\OrderForCollector;

use App\Models\OrderSystem\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderItemService
{
    public function cancelOrderItem(int $orderItemId)
    {
        try {
            $user = auth()->user();

            // Get the order item
            $orderItem = OrderItem::findOrFail($orderItemId);

            // Check if the user has permission to cancel this order item
            if ($user->isAdmin()) {
                // Admin can cancel any order item
            } elseif ($user->isCustomer() && $orderItem->order->user_id === $user->id) {
                // Customer can cancel only their own order items
            } elseif ($user->isMarket() && $orderItem->order->market_id === $user->market->id) {
                // Market can cancel order items related to their market
            } else {
                throw new \RuntimeException('Unauthorized access to cancel this order item.');
            }

            // Update the order item status to 'canceled'
            $orderItem->update(['status_id' => 20]); // status_id for canceled

            //return new OrderItemResource($orderItem);
           return $orderItem;

        } catch (\Exception $e) {
            throw new \RuntimeException('Order item cancellation failed: ' . $e->getMessage());
        }
    }
}
