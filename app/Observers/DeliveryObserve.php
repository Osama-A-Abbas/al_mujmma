<?php

namespace App\Observers;

use App\Models\OrderSystem\Delivery;

class DeliveryObserve
{
    /**
     * Handle the Delivery "created" event.
     */
    public function created(Delivery $delivery): void
    {
        //
    }

    /**
     * Handle the Delivery "updated" event.
     */
    public function updated(Delivery $delivery): void
    {
        $order = $delivery->order;
        if ($delivery->status_id === 25){
            $order->status_id = 18; //shipped
        }elseif($delivery->status_id === 26){
            $order->status_id = 19; //delivered
        }
    }

    /**
     * Handle the Delivery "deleted" event.
     */
    public function deleted(Delivery $delivery): void
    {
        //
    }

    /**
     * Handle the Delivery "restored" event.
     */
    public function restored(Delivery $delivery): void
    {
        //
    }

    /**
     * Handle the Delivery "force deleted" event.
     */
    public function forceDeleted(Delivery $delivery): void
    {
        //
    }
}
