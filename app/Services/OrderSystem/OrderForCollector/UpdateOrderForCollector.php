<?php
namespace App\Services\OrderSystem\OrderForCollector;

use App\Models\OrderSystem\OrderForCollector;
use App\Models\OrderSystem\Order;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\OrderSystem\OrderForCollector\OrderForCollectorRequest;
use App\Http\Requests\OrderSystem\OrderForCollector\UpdateOrderForCollectorRequest;

class UpdateOrderForCollector
{
    public function updateOrder(UpdateOrderForCollectorRequest $request, OrderForCollector $orderForCollector)
    {
        DB::beginTransaction();

        try {
            $user = auth()->user();

            // Ensure the order exists and belongs to the correct collector or market
            $order = $orderForCollector->order;

            // Collector can only update the status of their own orders
            if ($user->isCollector() && $order->collector_id !== $user->collector->id) {
                throw new \RuntimeException('You are not authorized to update this order.');
            }

            // Market can only update the status of orders belonging to their market
            if ($user->isMarket() && $order->market_id !== $user->market->id) {
                throw new \RuntimeException('You are not authorized to update this order.');
            }

            // Update the order's status
            $orderForCollector->status_id = $request->status_id; // Assuming the request contains status_id to be updated
            $orderForCollector->save();

            DB::commit();
            return $orderForCollector;

        } catch (\Exception $e) {
            DB::rollBack();
            throw new \RuntimeException('Error updating order: ' . $e->getMessage());
        }
    }
}
