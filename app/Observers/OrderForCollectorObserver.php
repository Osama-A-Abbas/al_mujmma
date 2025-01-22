<?php

namespace App\Observers;

use App\Models\OrderSystem\OrderForCollector;
use Illuminate\Support\Facades\Log;

class OrderForCollectorObserver
{
    /**
     * Handle the OrderForCollector "created" event.
     */
    public function created(OrderForCollector $orderForCollector): void
    {
        Log::info("OrderForCollector created: " . $orderForCollector->id);

        // Eager load the order relationship
        $order = $orderForCollector->load('order')->order;

        // Log current status_id
        Log::info("Current Order Status ID: " . $order->status_id);

        // Only update if status_id is not already 17
        if ($order->status_id !== 17) {
            $order->status_id = 17;
            $order->save();

            Log::info("Order Status ID updated to 17.");
        }
    }


    /**
     * Handle the OrderForCollector "updated" event.
     */
    public function updated(OrderForCollector $orderForCollector): void
    {
        // if ($orderForCollector->status_id === 35) {

        // }
    }

    /**
     * Handle the OrderForCollector "deleted" event.
     */
    public function deleted(OrderForCollector $orderForCollector): void
    {
        //
    }

    /**
     * Handle the OrderForCollector "restored" event.
     */
    public function restored(OrderForCollector $orderForCollector): void
    {
        //
    }

    /**
     * Handle the OrderForCollector "force deleted" event.
     */
    public function forceDeleted(OrderForCollector $orderForCollector): void
    {
        //
    }
}
