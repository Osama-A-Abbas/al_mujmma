<?php
// use App\Services\ProductsSystem\CategorySystem\MarketSubcategory\CreateMarketSubcategory;
namespace App\Services\ProductsSystem\CategorySystem\MarketSubcategory;

use App\Models\ProductsSystem\CategorySystem\MarketSubcategory;

use Illuminate\Support\Facades\Log;

class CreateMarketSubcategory
{
    public function execute($request)
    {
        $market = auth()->user()->market;

        $marketSubcategory = new MarketSubcategory;

        
        //$marketSubcategory->market_id = $market->id; // get the market_id from the authenticated user which must be a market (check done in middleware)
        $marketSubcategory->market_category_id = $request->market_category_id;
        $marketSubcategory->name = $request->name;
        $marketSubcategory->description = $request->description;
        $marketSubcategory->is_active = $request->is_active;

        // Save the model first to get the ID
        $marketSubcategory->save();

        // Handle image upload
        if ($request->hasFile('image')) {
            try {
                $marketSubcategory->image = $this->handleImageUpload($request->file('image'), $marketSubcategory->id, $market->id);
                $marketSubcategory->save(); // Save again to update the image field
            } catch (\Exception $e) {
                Log::error('Image upload failed: ' . $e->getMessage());
                return response()->json(['message' => 'Failed to upload image.'], 500);
            }
        }

        return $marketSubcategory;
    }

    private function handleImageUpload($image, $id, $market_id)
    {
        //$path = 'products-system/categories/market-sub-categories/' . $market_id .'/'. $id;

        $path = 'Markets/' . $market_id .'/categories/market-subcategories/'. $id;

        $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

        return $image->storeAs($path, $fileName, 'public');
    }
}
