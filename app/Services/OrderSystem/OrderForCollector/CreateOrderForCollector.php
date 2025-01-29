<?php

namespace App\Services\OrderSystem\OrderForCollector;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\OrderSystem\OrderForCollector\OrderForCollectorRequest;
use App\Models\OrderSystem\Order;
use App\Models\OrderSystem\OrderForCollector;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Service responsible for creating and processing orders for collectors.
 */
class CreateOrderForCollector
{
    /**
     * Executes the logic for creating an order for the collector.
     *
     * @param OrderForCollectorRequest $request
     * @return OrderForCollector
     * @throws Exception
     */
    public function execute(OrderForCollectorRequest $request)
    {
        $user = auth()->user();

        // Ensure the user is authenticated and has a collector profile
        if (!$user || !$user->collector) {
            throw new Exception('Unauthorized action: You must be a collector to perform this action.');
        }

        $collector = $user->collector;

        try {
            DB::beginTransaction();

            // Check if the order is already being collected by this collector
            $existingOrder = OrderForCollector::where('order_id', $request->order_id)
                ->where('collector_id', $collector->id)
                ->first();

            if ($existingOrder) {
                return response()->json(['message' => 'This order is already being collected by you.'], 403);
               // throw new Exception('This order is already being collected by you.');
            }

            // Fetch the order with its status and validate the current status
            $order = Order::find($request->order_id);

            if (in_array($order->status_id, [34, 36, 37])) {
                return response()->json(['message' => 'This order is already being collected or cannot be collected.'], 403);
                //throw new Exception('This order is already being collected or cannot be collected.');
            }

            // Ensure the collector belongs to the same market as the order
            if ($order->market_id !== $collector->market_id) {
                //throw new Exception('You are not authorized to collect this order.');
                return response()->json(['message' => 'You are not authorized to collect this order.'], 403);
            }

            // Create a new order for the collector
            $orderForCollector = OrderForCollector::create([
                'order_id' => $request->order_id,
                'collector_id' => $collector->id,
                'status_id' => 33, // Accepted by collector
                'is_collected' => false,
                'auto_replacement' => $request->boolean('auto_replacement', true),
            ]);

            DB::commit();
            return $orderForCollector;
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            Log::error("Order not found: {$request->order_id}", ['exception' => $e]);
            throw new Exception('The specified order does not exist.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Error creating order for collector: {$e->getMessage()}", ['exception' => $e]);
            throw new Exception('An error occurred while creating the Order For Collector.');
        }
    }
}
