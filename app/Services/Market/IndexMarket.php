<?php

namespace App\Services\Market;

use App\Http\Resources\Market\IndexMarketResource;
use App\Models\Market;

class IndexMarket
{
    public function execute()
    {

        // USE ONE OF THE FOLLOWING OR CREATE A SEPERATE FUNCTION FOR EACH
        $market = Market::paginate(100); // return a specific number of Collectors per page

        //$collector = Collector::all(); // return all Collector in the database

        return IndexMarketResource::collection($market); // when receiving multiple resources, use collection
    }
}
