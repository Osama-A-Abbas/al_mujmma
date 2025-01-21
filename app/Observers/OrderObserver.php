<?php

namespace App\Observers;

use App\Models\OrderSystem\Order;
use App\Models\OrderSystem\OrderItem;
use App\Models\ProductsSystem\ProductSystem\ProductItem;
use App\Services\General\OTP\OtpService;
use App\Services\OrderSystem\Delivery\DeliveryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Jobs\Order\SendorderEmail;

/**
 * Observer for handling order lifecycle events.
 */
class OrderObserver
{
    protected OtpService $otpService;

    /**
     * OrderObserver constructor.
     *
     * @param OtpService $otpService
     */
    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Handle the creating event for the order.
     *
     * @param Order $order
     */
    public function creating(Order $order)
    {
        // Additional logic before creating the order (if needed)
    }

    /**
     * Handle the created event for the order.
     *
     * @param Order $order
     */
    public function created(Order $order)
    {
        // Generate and set OTP for order retrieval
        $this->otpService->setOrderRetrievalOtp($order);

        DB::transaction(function () use ($order) {
            $this->processOrderItems($order);
            $this->reduceProductInventory($order);
            $this->deleteShoppingCart($order);
        });

        SendOrderEmail::dispatch($order);


        // Consider moving delivery setup to a dedicated job for better performance
        //$this->setupDelivery($order);
    }

    /**
     * Processes the shopping cart items into order items.
     *
     * @param Order $order
     */
    protected function processOrderItems(Order $order): void
    {
        $shoppingCart = $order->shoppingCart; // Assuming relationship
        if ($shoppingCart) {
            foreach ($shoppingCart->shoppingCartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_item_id' => $item->product_item_id,
                    'status_id' => 16, // Order status for processing
                    'quantity' => $item->quantity,
                    'unit_price' => $item->cart_item_price,
                    'total_price' => $item->cart_item_price * $item->quantity,
                ]);
            }
        } else {
            Log::warning("ShoppingCart for Order ID {$order->id} not found.");
        }
    }


    /**
     * Reduces the inventory of products based on the ordered items.
     *
     * For each ordered item, this method decrements the stock quantity of the
     * associated product item by the ordered quantity. If the product item is
     * not found, a log warning is triggered.
     *
     * @param Order $order The order containing the ordered items to reduce inventory for.
     */
    protected function reduceProductInventory(Order $order): void
{
    foreach ($order->shoppingCart->shoppingCartItems as $item) {
        $productItem = $item->productItem; // Using relationship instead of find
        if ($productItem) {
            $productItem->decrement('stock_quantity', $item->quantity);
        } else {
            Log::warning("ProductItem with ID {$item->product_item_id} not found.");
        }
    }
}

    // /**
    //  * Reduces the inventory of products based on the ordered items.
    //  *
    //  * @param Order $order
    //  */
    // protected function reduceProductInventory(Order $order): void
    // {
    //     foreach ($order->shoppingCart->shoppingCartItems as $item) {
    //         $productItem = ProductItem::find($item->product_item_id);
    //         if ($productItem) {
    //             $productItem->decrement('stock_quantity', $item->quantity);
    //         } else {
    //             Log::warning("ProductItem with ID {$item->product_item_id} not found.");
    //         }
    //     }
    // }

    /**
     * Deletes the shopping cart after processing the order.
     *
     * @param Order $order
     */
    protected function deleteShoppingCart(Order $order): void
    {
        $shoppingCart = $order->shoppingCart;
        if ($shoppingCart) {
            $shoppingCart->delete();
        } else {
            Log::warning("ShoppingCart for Order ID {$order->id} not found for deletion.");
        }
    }

    /**
     * Setups delivery for the order using DeliveryService.
     *
     * @param Order $order
     */
    protected function setupDelivery(Order $order): void
    {
        $deliveryService = resolve(DeliveryService::class);
        //$deliveryService->setupDelivery($order);
    }
}
