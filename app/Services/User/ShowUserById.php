<?php
// App\Services\Collector\ShowCollectorById;

namespace App\Services\Collector;

use App\Http\Resources\Collector\CollectorIndexResource;
use App\Models\Collector;
use App\Services\General\Auth\ValidateId;

// a general method that will be used to show a collector by id
class ShowCollectorById
{
    public function execute(int $id)
    {
        //made the function static because it doesn't depend on a state, thus it could be called like this
        $validationResponse = ValidateId::validateCollectorId($id);

        if ($validationResponse) {
            return $validationResponse;
        }

        $collector = Collector::findOrFail($id);


        if (!$collector) {
            return response()->json(['message' => 'Collector not found.'], 404);
        }

        return new CollectorIndexResource($collector);
    }


}
