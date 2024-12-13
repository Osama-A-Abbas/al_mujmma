<?php
// App\Services\Collector\ShowAuthCollector;

namespace App\Services\Collector;

use App\Http\Resources\Collector\CollectorIndexResource;
use App\Models\Collector;

// show the authentacted collectror, the collector must be logged in to use this function
// will be used to return private data, like personal profile data, full data of the collector
class ShowAuthCollector
{
    public function execute()
    {
        $user = auth()->user();
        $collector = $user->collector;

        if (!$collector) {
            return response()->json(['message' => 'Collector not found.'], 404);
        }

        return new CollectorIndexResource($collector);
    }
}
