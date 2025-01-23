<?php

namespace App\Services\OrderSystem\Delivery;

use App\Models\OrderSystem\Delivery;

class IndexDelivery
{
    public function execute(array $filters, int $perPage = 20)
    {
        try {
            // Start a query builder
            $query = Delivery::query();

            // Dynamically apply filters
            foreach ($filters as $key => $value) {
                if (empty($value)) {
                    continue; // Skip empty or null filters
                }

                switch ($key) {
                    case 'order_id':
                    case 'status_id':
                    case 'delivery_service_provider_id':
                        $query->where($key, $value);
                        break;

                    case 'delivery_date_from': // Filter by delivery date range
                        $query->whereDate('delivery_date', '>=', $value);
                        break;

                    case 'delivery_date_to':
                        $query->whereDate('delivery_date', '<=', $value);
                        break;

                    case 'delivery_fee_min': // Filter by delivery fee range
                        $query->where('delivery_fee', '>=', $value);
                        break;

                    case 'delivery_fee_max':
                        $query->where('delivery_fee', '<=', $value);
                        break;

                    case 'delivery_requires_collection':
                        $query->where('delivery_requires_collection', $value);
                        break;

                    default:
                        // Log or handle unsupported filters
                        break;
                }
            }

            // Apply pagination
            $deliveries = $query->with(['order', 'status', 'serviceProvider'])->paginate($perPage);

            return $deliveries;
        } catch (\Illuminate\Database\QueryException $e) {
            throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        }
    }
}
