<?php
// use App\Services\ProductsSystem\CategorySystem\MarketSubcategory\ShowMarketSubcategory;
namespace App\Services\ProductsSystem\CategorySystem\MarketSubcategory;

use App\Http\Resources\ProductsSystem\MarketSubcategory\IndexMarketSubCategoryResource;
use App\Models\Market;
use App\Models\ProductsSystem\CategorySystem\MarketSubcategory;
use Illuminate\Support\Facades\Log;

class ShowMarketSubcategory // show a market category by its id
{
    //show a market subcategory by the subcategory_id
    public function showBySubcategoryId($subcategory_id)
    {
        $marketSubcategories = MarketSubcategory::findOrFail($subcategory_id);

        //return  $marketSubcategories;
        return new IndexMarketSubCategoryResource($marketSubcategories);
    }


    // show all subcategories of a market by the market_id
    public function showSubcategoriesByMarketId($market_id)
    {
        // Find the market or fail with a 404 if not found
    $market = Market::findOrFail($market_id);

    // Get all subcategories for the market via the relationships
    $subcategories = MarketSubcategory::whereIn(
        'market_category_id',
        $market->marketCategories->pluck('id')
    )->get();

    return IndexMarketSubCategoryResource::collection($subcategories);
    }


    // show all subcategories of a market_category by the market_category_id
    public function showSubcategoriesByMarketCategoryId($market_category_id)
    {
        $marketSubcategories = MarketSubcategory::where('market_category_id',$market_category_id)->get();

        //return   $marketSubcategories;
         return IndexMarketSubCategoryResource::collection($marketSubcategories);
    }

    public function filter($request)
    {
        try {
            // Start building the query
            $query = MarketSubcategory::query();

            // Validate incoming request parameters
            $validated = $request->validate([
                'subcategory_id' => 'nullable|integer|exists:market_subcategories,id',
                'market_id' => 'nullable|integer|exists:markets,id',
                'market_category_id' => 'nullable|integer|exists:market_categories,id',
            ]);

            // Filter by subcategory ID
            if ($request->has('subcategory_id')) {
                $query->where('id', $validated['subcategory_id']);
            }

            // Filter by market ID using relationships
            if ($request->has('market_id')) {
                $query->whereHas('marketCategory.market', function ($q) use ($validated) {
                    $q->where('id', $validated['market_id']);
                });
            }

            // Filter by market category ID
            if ($request->has('market_category_id')) {
                $query->where('market_category_id', $validated['market_category_id']);
            }

            // Execute the query and get the results
            $results = $query->get();

            // Return the results as JSON
            return response()->json([
                'success' => true,
                'data' => $results,
            ]);
        } catch (\Exception $e) {
            // Log the error and return a user-friendly response
            Log::error('Filter Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while filtering subcategories.',
            ], 500);
        }
    }

}
