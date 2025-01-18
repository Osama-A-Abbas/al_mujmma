<?php

namespace App\Services\OrderSystem\Delivery;

use App\Models\OrderSystem\Delivery;
use App\Models\OrderSystem\Order;
use App\Models\ProductsSystem\CategorySystem\ProductCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeliveryService
{
    public function setupDelivery(Order $order)
    {
        if ($order->market->has_active_collectors) {
            $order->delivery_requires_collector = false;
        } else {
            $order->delivery_requires_collector = true;
            $order->market_has_collector = false;
        }
        $order->save();
    }
}
