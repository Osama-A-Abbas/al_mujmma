<?php

namespace App\Services\OrderSystem\Order;

use App\Models\Order;
use App\Http\Resources\Order\OrderResource;

class ShowOrder
{
    public function showOrder(int $orderId)
    {
        try {

            $order = Order::find($orderId);

            return OrderResource::collection($order);

        } catch (\Exception $e) {
            throw new \RuntimeException('Order not found: ' . $e->getMessage());
        }
    }
}
