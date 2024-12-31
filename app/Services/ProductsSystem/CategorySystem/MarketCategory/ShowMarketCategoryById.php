<?php
//use App\Services\ProductsSystem\CategorySystem\MarketCategory\ShowMarketCategoryById;
namespace App\Services\ProductsSystem\CategorySystem\MarketCategory;

use App\Http\Resources\ProductsSystem\MarketCategory\IndexMarketCategoryResource;
use App\Models\ProductsSystem\CategorySystem\MarketCategory;

class ShowMarketCategoryById // show a market category by its id
{
    public function execute($id)
    {
        $marketCategory = MarketCategory::findOrFail($id);

        return new IndexMarketCategoryResource($marketCategory);
    }
}
