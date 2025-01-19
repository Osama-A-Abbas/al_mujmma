<?php

namespace App\Services\OrderSystem\Delivery;
//@Osama-A-Abbas
use App\Models\OrderSystem\Delivery;
use App\Models\OrderSystem\Order;
use App\Models\ProductsSystem\CategorySystem\ProductCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeliveryService
{

       /**
     * Set the delivery_requires_collection flag in the Delivery model
     *
     * @param Order $order
     * @return void
     */
    public function setDeliveryRequiresCollection(Order $order)
    {
        $delivery = new Delivery();
        $delivery->order_id = $order->id;
        $delivery->delivery_requires_collection = true; // Set flag for collection required
        $delivery->save();
    }



    // this function is used in the OrderObserver as part of the order creation process
    //it only sets the delivery_requires_collection and market_has_collector fields
    // // in the orders table, !!IT DOES NOT SET THE ACTUAL DELIVERY!!@Osama-A-Abbas
    // public function setupDelivery(Order $order)
    // {
    //     //check if market has active collectors
    //     if ($order->market->has_active_collectors) {

    //         // false: delivery does not require *collection*,
    //         // delivery guy only *delivers* the order
    //         $order->delivery_requires_collection = false; // no collection, only delivery

    //         // الي يرسل لمندوب التوصيل يكون تويصل فقط, اذا كان ترو يعني توصيل وتجميع APIاذا هذا فالس, يعني ال
    //         // if ($order->market_has_collector == true)....

    //     } else {

    //         // delivery guy *collects* AND *delivers* the order
    //         $order->delivery_requires_collection = true;

    //         // set that the market had no active collector during the order time
    //         $order->market_has_collector = false;
    //     }
    //     $order->save();
    // }



    // public function createDelivery(Order $order)
    // {
    //     $delivery = new Delivery();
    //     $delivery->order_id = $order->id;
    //     $delivery->status_id = 20; // 20 = in_transit, 21 = delivered
    //     //$delivery->delivery_date = now(); // no idea, maybe set it like 2 days from current time or smth

    //     // default delivery fee, maybe need to get it from request, or calc it somehow
    //     // based on the the distance between market address and user address
    //     //$delivery->delivery_fee = 9;
    //     $this->userChooseDeliveryServiceProvider($delivery);
    // }
    // public function userChooseDeliveryServiceProvider(Delivery $delivery, $request): Delivery
    // {
    //     $delivery->delivery_service_provider_id = $request->delivery_service_provider_id;
    //     $delivery->delivery_fee = $request->delivery_fee;
    //     $delivery->save();
    //     return $delivery;
    // }
}
