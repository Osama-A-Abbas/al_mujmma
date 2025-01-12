<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\OrderItem;


class CreateOrder
{
    public function createOrder($orderData)
    {
        // Create the order
        $order = Order::create([
            'user_id' => $orderData['user_id'],
            'market_id' => $orderData['market_id'],
            'status_id' => $orderData['status_id'],
            'address_id' => $orderData['address_id'],
            'transaction_id' => $orderData['transaction_id'],
            'payment_method_id' => $orderData['payment_method_id'],
            'order_date' => now(),
            'total_amount' => $orderData['total_amount'],
            'delivery_method' => $orderData['delivery_method'],
            'retrieval_otp' => $orderData['retrieval_otp'],
        ]);

        // Add order items
        foreach ($orderData['items'] as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_item_id' => $item['product_item_id'],
                'unit_price' => $item['unit_price'],
                'quantity' => $item['quantity'],
                'total_price' => $item['total_price'],
            ]);
        }

        return $order;
    }
}
