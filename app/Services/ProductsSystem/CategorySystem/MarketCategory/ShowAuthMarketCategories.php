<?php
//use App\Services\ProductsSystem\CategorySystem\MarketCategory\ShowOneMarketCategories;
namespace App\Services\ProductsSystem\CategorySystem\MarketCategory;

use App\Http\Resources\ProductsSystem\MarketCategory\IndexMarketCategoryResource;
use App\Models\ProductsSystem\CategorySystem\MarketCategory;

//returns all the categories for one specific market given the market_id
class ShowAuthMarketCategories // show one market categories by market_id
{
    public function execute()
    {
        $market = auth()->user()->market;
        $marketCategory = MarketCategory::where('market_id', $market->id)->get();

        return IndexMarketCategoryResource::collection($marketCategory);
    }
}
