<?php
namespace App\Services\ProductsSystem\CategorySystem\MarketCategory;

use App\Models\ProductsSystem\CategorySystem\MarketCategory;
use Illuminate\Support\Facades\Auth;

class DeleteMarketCategory
{
    public function execute($category_id)
    {
        $market = Auth()->user()->market;
        // Find the Global Category or throw a 404 if not found
        $marketCategory = MarketCategory::where('market_id', $market->id)->where('id', $category_id)->firstOrFail();

        // Collect global category information before deleting
        $categoryInfo = $marketCategory->only(['id', 'name', 'description', 'image']);

        // Delete the global category
        $marketCategory->delete();

        return [
            'deleted_market_category_info' => $categoryInfo,
            'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
        ];
    }
}
