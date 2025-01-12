<?php
// App\Services\Collector\ShowMarketById;

namespace App\Services\Market;

use App\Http\Resources\Market\IndexMarketResource;
use App\Models\Market;
use App\Services\General\Auth\ValidateId;
use App\Http\Resources\Market\PublicMarketInfoResource;


// a general method that will be used to show a collector by id
class ShowMarketById
{
    public function execute(int $id)
    {
        //made the function static because it doesn't depend on a state, thus it could be called like this
        $validationResponse = ValidateId::validateMarketId($id);

        if ($validationResponse) {
            return $validationResponse;
        }

        $market = Market::findOrFail($id);


        if (!$market) {
            return response()->json(['message' => 'Collector not found.'], 404);
        }

        return new IndexMarketResource($market);
    }

    public function showMarketsPublicInfo()
    {
        $market = Market::paginate(20);

        return PublicMarketInfoResource::collection($market);
    }

}
