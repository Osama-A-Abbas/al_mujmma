<?php

namespace App\Services\OrderSystem\OrderForCollector;

use App\Models\OrderSystem\OrderForCollector;
use Illuminate\Support\Facades\DB;

class DeleteOrderForCollector // only used by admin
{
    public function deleteOrder(OrderForCollector $orderId)
    {
        DB::beginTransaction();

        try {
            $order = OrderForCollector::findOrFail($orderId);
            $order->delete();

            DB::commit();

            return response()->json(['message' => 'Order deleted successfully.'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \RuntimeException('Error deleting order: ' . $e->getMessage());
        }
    }
}
