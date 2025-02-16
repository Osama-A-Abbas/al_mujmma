<?php

namespace App\Services\OrderSystem\Order;

use App\Models\OrderSystem\Order;
use Illuminate\Support\Facades\DB;

class DeleteOrder
{
    public function deleteOrder(int $orderId)
    {
        DB::beginTransaction();

        try {
            $order = Order::findOrFail($orderId);
            $order->delete();

            DB::commit();

            return response()->json(['message' => 'Order deleted successfully.'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \RuntimeException('Error deleting order: ' . $e->getMessage());
        }
    }
}
