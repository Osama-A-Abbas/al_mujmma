<?php
// use App\Services\ProductsSystem\CategorySystem\MarketCategory\IndexMarketCategory;
namespace App\Services\ProductsSystem\CategorySystem\MarketCategory;

use App\Http\Resources\ProductsSystem\MarketCategory\IndexMarketCategoryResource;
use App\Models\ProductsSystem\CategorySystem\MarketCategory;

class IndexMarketCategory
{
    public function execute()
    {
        $marketCategories = MarketCategory::all();

        //return $marketCategories;
        return IndexMarketCategoryResource::collection($marketCategories);
    }
}
