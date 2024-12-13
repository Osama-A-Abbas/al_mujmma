<?php

namespace App\Services\Collector;

use App\Http\Resources\Collector\CollectorIndexResource;
use App\Models\Collector;

class IndexCollector
{
    public function execute()
    {

        // USE ONE OF THE FOLLOWING OR CREATE A SEPERATE FUNCTION FOR EACH
        $collector = Collector::paginate(10); // return a specific number of Collectors per page

        //$collector = Collector::all(); // return all Collector in the database

        return CollectorIndexResource::collection($collector); // when receiving multiple resources, use collection
    }
}
