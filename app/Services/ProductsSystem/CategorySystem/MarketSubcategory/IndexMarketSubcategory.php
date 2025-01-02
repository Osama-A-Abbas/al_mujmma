<?php
// use App\Services\ProductsSystem\CategorySystem\MarketSubcategory\IndexMarketSubcategory;
namespace App\Services\ProductsSystem\CategorySystem\MarketSubcategory;

use App\Http\Resources\ProductsSystem\MarketSubcategory\IndexMarketSubCategoryResource;
use App\Models\ProductsSystem\CategorySystem\MarketSubcategory;

class IndexMarketSubcategory
{
    public function execute()
    {
        $marketSubcategories = MarketSubcategory::all();

        //return $marketCategories;
        return IndexMarketSubCategoryResource::collection($marketSubcategories);
    }
}
