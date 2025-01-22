<?php

namespace App\Services\OrderSystem\OrderForCollector;

use App\Models\OrderSystem\OrderForCollector;
use App\Http\Resources\OrderForCollectorResource;

class IndexOrderForCollector
{
    public function execute(array $filters, int $perPage)
    {
        $user = auth()->user(); // Get the authenticated user
        $query = OrderForCollector::query();

        // Role-based access control
        if ($user->isAdmin()) {
            // Admin can access all records
        } elseif ($user->isMarket()) {
            // Market can only access orders related to their market
            if ($user->market) {
                $query->whereHas('collector', function ($q) use ($user) {
                    $q->where('market_id', $user->market->id);
                });
            } else {
                // If market is null, return empty results
                return ['unauthorized'];
            }
        } elseif ($user->isCollector()) {
            // Collector can only access their own orders
            $query->where('collector_id', $user->collector->id);
        } else {
            // For unauthorized roles, return empty results
            return ['unauthorized'];
        }

        // Define filter mappings
        $filterMappings = [
            'market_id' => '=',
            'collector_id' => '=',
            'order_id' => '=',
            'status_id' => '=',
            'is_collected' => '=',
            'date_from' => '>=',
            'date_to' => '<=',
        ];

        // Apply filters to the query
        foreach ($filters as $key => $value) {
            if ($value !== null && isset($filterMappings[$key])) {
                $operator = $filterMappings[$key];

                if ($key === 'date_from') {
                    $query->where('created_at', $operator, $value); // Filter by creation date (from)
                } elseif ($key === 'date_to') {
                    $query->where('created_at', $operator, $value); // Filter by creation date (to)
                } else {
                    $query->where($key, $operator, $value); // Generic filter
                }
            }
        }

        // Paginate and return the results as a resource collection
        $orderForCollectors = $query->paginate($perPage);

        return OrderForCollectorResource::collection($orderForCollectors);
    }
}
