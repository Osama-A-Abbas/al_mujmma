<?php

namespace App\Observers;
use App\Models\Order;
class OrderObserver
{
// In an observer
    public function creating(Order $order)
    {
        // if (is_null($order->order_date)) {
        //     $order->order_date = now();
        // }
    }
}
