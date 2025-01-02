<?php
namespace App\Services\ProductsSystem\CategorySystem\MarketCategory;

use App\Models\ProductsSystem\CategorySystem\GlobalCategory;
use App\Models\ProductsSystem\CategorySystem\MarketCategory;
use App\Models\Market;

use Illuminate\Support\Facades\Log;

class CreateMarketCategory
{
    public function execute($request)
    {
        $market = auth()->user()->market;

        $marketCategory = new MarketCategory;

        $marketCategory->market_id = $market->id; // get the market_id from the authenticated user which must be a market (check done in middleware)
        $marketCategory->global_category_id = $request->global_category_id;
        $marketCategory->name = $request->name;
        $marketCategory->description = $request->description;
        $marketCategory->is_active = $request->is_active;

        // Save the model first to get the ID
        $marketCategory->save();

        // Handle image upload
        if ($request->hasFile('image')) {
            try {
                $marketCategory->image = $this->handleImageUpload($request->file('image'), $marketCategory->id, $market->id);
                $marketCategory->save(); // Save again to update the image field
            } catch (\Exception $e) {
                Log::error('Image upload failed: ' . $e->getMessage());
                return response()->json(['message' => 'Failed to upload image.'], 500);
            }
        }

        return $marketCategory;
    }

    private function handleImageUpload($image, $id, $market_id)
    {
        //$path = 'products-system/categories/market-categories/' . $market_id .'/'. $id;

        $path = 'Markets/' . $market_id .'/categories/market-categories/'. $id;
        $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

        return $image->storeAs($path, $fileName, 'public');
    }
}
