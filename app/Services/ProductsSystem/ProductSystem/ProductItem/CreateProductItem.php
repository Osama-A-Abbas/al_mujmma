<?php
//use App\Services\ProductsSystem\ProductSystem\Product\CreateProduct;
namespace App\Services\ProductsSystem\ProductSystem\ProductItem;
use App\Models\ProductsSystem\ProductSystem\ProductItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateProductItem
{
    public function execute($request)
    {
        try {
            $market = auth()->user()->market;
            DB::beginTransaction();

            $productItem = new ProductItem();

            $productItem->original_price = $request->original_price;
            $productItem->sale_price = $request->sale_price;
            $productItem->stock_quantity = $request->stock_quantity;
            //$productItem->market_id = $request->market_id; //!!!changed here!!!
            $productItem->market_id = $market->id;  // instead get market id from the token
            $productItem->product_id = $request->product_id;

            // Save the model first to get the ID
            $productItem->save();

            // Handle image upload
            if ($request->hasFile('barcode_image')) {
                try {
                    $productItem->barcode_image = $this->handleImageUpload($request->file('barcode_image'), $productItem->id, $market->id);
                    $productItem->save(); // Save again to update the image field
                } catch (\Exception $e) {
                    Log::error('Image upload failed: ' . $e->getMessage());
                    return response()->json(['message' => 'Failed to upload image.'], 500);
                }
            }

            DB::commit();

            return $productItem;
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    private function handleImageUpload($image, $id, $market_id)
    {

        $path = 'Markets/' . $market_id .'/products/' . $id .'/barcode-image/';
        $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

        return $image->storeAs($path, $fileName, 'public');
    }
}
