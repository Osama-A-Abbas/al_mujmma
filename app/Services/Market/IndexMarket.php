<?php

namespace App\Services\Market;

use App\Http\Resources\Market\IndexMarketResource;
use App\Models\Market;

class IndexMarket
{
    public function execute(array $filters, int $perPage = 20)
    {
        try {
            // Start a query builder with Market
            $query = Market::query();

            // Join with the users table to filter on user attributes
            $query->join('users', 'markets.user_id', '=', 'users.id')
                ->select('markets.*', 'users.name', 'users.email', 'users.phone'); // Select specific fields if needed

            // Apply filters for user attributes
            foreach ($filters as $key => $value) {
                if (in_array($key, ['name', 'email', 'phone'])) {
                    $query->where("users.$key", 'LIKE', '%' . $value . '%');
                } elseif (in_array($key, ['market_name', 'market_branch'])) {
                    $query->where("markets.$key", 'LIKE', '%' . $value . '%');
                } elseif ($value !== null) {
                    $query->where("markets.$key", $value); // Default to Market fields
                }
            }

            // Apply pagination and return paginated results
            $market = $query->paginate($perPage);
            return $market; // Return as needed (or transform using a resource)
        } catch (\Illuminate\Database\QueryException $e) {
            throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        }
    }
}
