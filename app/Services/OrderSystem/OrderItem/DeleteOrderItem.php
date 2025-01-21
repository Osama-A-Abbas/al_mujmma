<?php

namespace App\Services\OrderSystem\OrderItem;

use App\Models\OrderSystem\OrderItem;
use Illuminate\Support\Facades\DB;

class DeleteOrderItem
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
