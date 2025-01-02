<?php

namespace App\Http\Resources\ProductsSystem\MarketSubcategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexMarketSubCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "market_subcategory_info" => [
                'market_subcategory_id' => $this->id,
                'market_subcategory_name' => $this->name,
                'description' => $this->description,
                'image' => $this->image,
                'is_active' => $this->is_active,
                "belongs_to_the_market_category" => $this->marketCategory->name,
                'market_category_id' => $this->market_category_id,
                "belongs_to_the_global_category" => $this->marketCategory->globalCategory->name,
                "global_category_id" => $this->marketCategory->globalCategory->id,
                'belongs_to_the_market' => $this->marketCategory->market->market_name,
                'market_id' => $this->marketCategory->market->id,
            ],
        ];
    }
}
