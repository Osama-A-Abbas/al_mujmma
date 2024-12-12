<?php

namespace App\Services\Collector;

use App\Http\Resources\Collector\CollectorIndexResource;
use App\Models\Collector;

class ShowCollector
{
    public function execute(Collector $collector)
    {
        $collectorId = auth()->collector()->id;
        
        return new CollectorIndexResource($collector);
    }
}
