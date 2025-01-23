<?php

namespace App\Services\OrderSystem\Delivery;

use App\Models\OrderSystem\Delivery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateDelivery
{
    public function execute($request, int $id)
    {
        try {
            // Begin a database transaction
            DB::beginTransaction();

            // Find the delivery record by ID
            $delivery = Delivery::find($id);

            if (!$delivery) {
                return response()->json([
                    'message' => 'Delivery not found.',
                ], 404);
            }

            // Update only the status and delivery_date fields
            $delivery->status_id = $request->status_id;
            $delivery->delivery_date = $request->delivery_date;
            $delivery->save();

            // Commit the transaction
            DB::commit();

            // Log success and return the updated delivery
            Log::info('Delivery updated successfully. ID: ' . $id);
            return response()->json([
                'message' => 'Delivery updated successfully.',
                'delivery' => $delivery,
            ], 200);

        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();
            Log::error('UpdateDelivery Error: ' . $e->getMessage());

            // Return error response
            return response()->json([
                'message' => 'An error occurred while updating the delivery.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
