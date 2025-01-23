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

            if($delivery = Delivery::where('order_id', $request->order_id)->whereIn('status_id', [33, 26,25])->first()){
                throw new \RuntimeException('The specified order already has a delivery.');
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
            $delivery->status_id = 33; // accepted
            $delivery->delivery_date = $request->delivery_date;
            $delivery->delivery_fee = $request->delivery_fee;
            $delivery->delivery_service_provider_id = $deliveryServiceProvider->id;
            $delivery->delivery_requires_collection = !$order->is_collector_available;
            $delivery->save(); // Save the delivery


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
}
