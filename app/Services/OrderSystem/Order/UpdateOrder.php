<?php

namespace App\Services\OrderSystem\Order;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Order\OrderRequest;

class UpdateOrder
{
    public function updateOrder(OrderRequest $request, int $orderId)
    {
        DB::beginTransaction();

        try {
            $order = Order::findOrFail($orderId);
            $order->update($request);

            DB::commit();

            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \RuntimeException('Error updating order: ' . $e->getMessage());
        }
    }
}
