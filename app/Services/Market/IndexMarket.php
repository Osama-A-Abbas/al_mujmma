<?php

namespace App\Services\Market;

use App\Http\Resources\Market\IndexMarketResource;
use App\Models\Market;

class IndexMarket
{
    public function execute()
    {

        // USE ONE OF THE FOLLOWING OR CREATE A SEPERATE FUNCTION FOR EACH
        $collector = Market::paginate(10); // return a specific number of Collectors per page

        //$collector = Collector::all(); // return all Collector in the database

        return IndexMarketResource::collection($collector); // when receiving multiple resources, use collection
    }
}
