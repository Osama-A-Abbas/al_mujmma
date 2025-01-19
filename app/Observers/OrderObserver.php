<?php

namespace App\Observers;

use App\Models\OrderSystem\Order;
use App\Models\OrderSystem\OrderItem;
use App\Models\ProductsSystem\ProductSystem\ProductItem;
use App\Services\General\OTP\OtpService;
use App\Services\OrderSystem\Delivery\DeliveryService;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    protected $otpService;

    public function __construct(
        OtpService $otpService
    ) {
        $this->otpService = $otpService;
    }

    // In an observer
    public function creating(Order $order)
    {
        //check if market has active collectors
        if ($order->market->has_active_collectors) {
            // true: market has active collectors, DELIVERY GUY ONLY DELIVERS
            $order->is_collector_available = true;
        } else {
            // false: market has NO active collectors, DELIVERY GUY COLLECTS AND DELIVERS
            $order->is_collector_available = false;
        }
        $order->save();
    }

    public function created(Order $order)
    {
        $this->otpService->setOrderRetrievalOtp($order);
        // TODO: create job + send email later

        /////////////////////////////////////////////////////////
        //      Create order items and update product inventory
        /////////////////////////////////////////////////////////
        $shoppingCart = $order->shoppingCart; // Assuming relationship
        if ($shoppingCart) {
            foreach ($shoppingCart->shoppingCartItems as $shoppingCartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_item_id' => $shoppingCartItem->product_item_id,
                    'quantity' => $shoppingCartItem->quantity,
                    'total_price' => $shoppingCartItem->cart_item_price,
                ]);

                // Reduce product inventory and save
                $productItem = ProductItem::find($shoppingCartItem->product_item_id);
                if ($productItem) {
                    $productItem->quantity -= $shoppingCartItem->quantity;
                    $productItem->save();
                } else {
                    // Log a warning or handle missing product_item
                    Log::warning("ProductItem with ID {$shoppingCartItem->product_item_id} not found.");
                }
            }

            // Consider moving the deletion of shoppingCart after the order is completed
            $shoppingCart->delete(); // Soft delete after processing
        } else {
            Log::warning("ShoppingCart for Order ID {$order->id} not found.");
        }

        // CREATE TRANSACTION HERE !!!!! @Osama-A-Abbas @ny0y

        
        //هنا ضيف الخوارزمية الي تحل مشكلة تقسيم الطلبات بين الكوليكترز التابعين لنفس المتجر


        ///////////////////////////////////////////////////////////////////
        //
        // $deliveryService = new DeliveryService();
        // $deliveryService->setupDelivery($order);
    }
}
