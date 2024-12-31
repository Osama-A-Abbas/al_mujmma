<?php

namespace App\Http\Resources\ProductsSystem\MarketCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexMarketCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "market_category_info" => [ // Removed ":" to fix potential formatting issues
                'market_category_id' => $this->id,
                'market_category_name' => $this->name,
                'description' => $this->description,
                'image' => $this->image,
                'is_active' => $this->is_active,
                "belongs_to_the_global_category" => $this->globalCategory->name,
                'global_category_id' => $this->global_category_id,
                'belongs_to_the_market' => $this->market->market_name,
                'market_id' => $this->market_id,
            ],
        ];
    }
}
