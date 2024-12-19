<?php
// App\Services\Collector\ShowAuthMarket;

namespace App\Services\Market;

use App\Http\Resources\Market\IndexMarketResource;
use App\Models\Market;

// show the authentacted market, the market must be logged in to use this function
// will be used to return private data, like personal profile data, full data of the market
class ShowAuthMarket
{
    public function execute()
    {
        $user = auth()->user();
        $market = $user->market;

        if (!$market) {
            return response()->json(['message' => 'Collector not found.'], 404);
        }

        return new IndexMarketResource($market);
    }
}
