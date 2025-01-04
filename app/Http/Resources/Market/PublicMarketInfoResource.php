<?php
// use App\Http\Resources\Market\PublicMarketInfoResource;
namespace App\Http\Resources\Market;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicMarketInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            //using the relationship 'user' to access the Markets's data in the users_table
            // *$this* : represents the current Collector Model.
            // ->user : represents the relationship between the Market Model and the User Model
            // once you are there, you can access the data in the users_table
            'market_info' => [
                'market_id' => $this->id,
                'market_name' => $this->market_name,
                'market_branch' => $this->market_branch,
                'market_logo' => $this->market_logo,
            ]
        ];
    }
}
