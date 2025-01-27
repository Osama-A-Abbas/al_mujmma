<?php

namespace App\Services\OrderSystem\OrderForCollector;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\OrderSystem\OrderForCollector\OrderForCollectorRequest;
use App\Models\OrderSystem\OrderForCollector;
use Exception;

/**
 * Service responsible for creating and processing orders.
 */
class CreateOrderForCollector
{
    public function execute(OrderForCollectorRequest $request)
    {
        $collector = auth()->user()->collector;

        try {
            DB::beginTransaction();

            // Check if the order is already being collected by this collector
            $existingOrder = OrderForCollector::where('order_id', $request->order_id)
                ->where('collector_id', $collector->id)
                ->first();

            if ($existingOrder) {
                throw new Exception('This order is already being collected by you.');
            }

            // Optional: Check the order's current status if required
            $orderStatus = OrderForCollector::where('order_id', $request->order_id)->value('status_id');
            if (in_array($orderStatus, [34, 36, 37])) {
                // Statuses not allowed for a new collector action
                throw new Exception('This order is already being collected or cannot be collected.');
            }

            // Create the new order for the collector
            $orderForCollector = new OrderForCollector();
            $orderForCollector->order_id = $request->order_id;
            $orderForCollector->collector_id = $collector->id;
            $orderForCollector->status_id = 33; // accepted by collector
            $orderForCollector->is_collected = false;
            $orderForCollector->auto_replacement = $request->auto_replacement;
            $orderForCollector->save();

            DB::commit();
            return $orderForCollector;

        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            throw new Exception('An error occurred while creating the Order For Collector.');
        }
    }
}
