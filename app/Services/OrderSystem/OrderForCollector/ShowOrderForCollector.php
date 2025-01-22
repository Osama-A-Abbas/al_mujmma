<?php

namespace App\Services\OrderSystem\OrderForCollector;

use App\Models\OrderSystem\OrderForCollector;
use App\Http\Resources\OrderForCollectorResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowOrderForCollector
{
    /**
     * Show details of an OrderForCollector entry.
     *
     * @param OrderForCollector $orderForCollector
     * @return OrderForCollectorResource
     */
    public function show(OrderForCollector $orderForCollector)
    {
        try {
            $user = auth()->user();

            // Check if the user is authorized to view this order for collector
            // Admins can view any order
            if ($user->isAdmin()) {
                return $orderForCollector;
            }

            // Collectors can view only their assigned orders
            if ($user->isCollector() && $orderForCollector->collector_id === $user->collector->id) {
                return $orderForCollector;
            }

            // Customers can view only orders related to them
            if ($user->isCustomer() && $orderForCollector->order->user_id === $user->id) {
                return $orderForCollector;
            }

            // If the user is a market, they can view orders related to their market
            if ($user->isMarket() && $orderForCollector->order->market_id === $user->market->id) {
                return $orderForCollector;
            }

            // If none of the conditions match, throw an unauthorized exception
            throw new \RuntimeException('Unauthorized access to this OrderForCollector.');

        } catch (ModelNotFoundException $e) {
            throw new \RuntimeException('OrderForCollector not found: ' . $e->getMessage());
        } catch (\Exception $e) {
            throw new \RuntimeException('An error occurred: ' . $e->getMessage());
        }
    }
}
