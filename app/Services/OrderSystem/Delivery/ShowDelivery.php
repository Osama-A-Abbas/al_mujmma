<?php

namespace App\Services\OrderSystem\Delivery;

use App\Models\OrderSystem\Delivery;

class ShowDelivery
{
    public function execute($deliveryId)
    {
        try {
            $delivery = Delivery::findOrFail($deliveryId);

            return response()->json([
                'success' => true,
                'data' => $delivery,
            ],  200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Delivery not found.'], 404);
        }
    }
}
