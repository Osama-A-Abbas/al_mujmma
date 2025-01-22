<?php

namespace App\Services\OrderSystem\Delivery;

use App\Models\OrderSystem\Delivery;
use App\Http\Requests\OrderSystem\Delivery\CreateDeliveryRequest;
use App\Models\OrderSystem\DeliveryServiceProvider;
use App\Models\OrderSystem\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateDelivery
{

    public function execute(CreateDeliveryRequest $request)
    {
        try {
            DB::beginTransaction();

            // Validate the order exists
            $order = Order::find($request->order_id);
            if (!$order) {
                throw new \RuntimeException('The specified order was not found.');
            }

            // Validate the delivery service provider exists and matches the provided API token
            $deliveryServiceProvider = DeliveryServiceProvider::where('id', $request->delivery_service_provider_id)
                ->where('api_auth_token', $request->api_auth_token)
                ->first();
            if (!$deliveryServiceProvider) {
                throw new \RuntimeException('Invalid delivery service provider or authentication token.');
            }

            // Create and populate the Delivery instance
            $delivery = new Delivery();
            $delivery->order_id = $request->order_id;
            $delivery->delivery_date = $request->delivery_date;
            $delivery->delivery_fee = $request->delivery_fee;
            $delivery->delivery_service_provider_id = $deliveryServiceProvider->id;
            $delivery->delivery_requires_collection = !$order->is_collector_available;

            // Save the delivery
            $delivery->save();

            DB::commit();
            return $delivery;
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction on error
            Log::error('Error creating delivery', [
                'order_id' => $request->order_id,
                'delivery_service_provider_id' => $request->delivery_service_provider_id,
                'error' => $e->getMessage()
            ]);

            // Throw a generic runtime exception with a user-friendly message
            throw new \RuntimeException('An error occurred while processing the delivery. Please try again later.');
        }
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
