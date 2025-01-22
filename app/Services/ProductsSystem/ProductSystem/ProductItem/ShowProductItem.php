<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductItem;

use App\Models\ProductsSystem\ProductSystem\ProductItem;
use App\Http\Resources\ProductsSystem\Products\ProductItemResource;

class ShowProductItem
{

    public function execute(int $product_id)
    {
        try {
            $productItem = ProductItem::findOrFail($product_id);

            return response()->json([
                'success' => true,
                'data' => new ProductItemResource($productItem),
                //'data' => $productItem,

            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Product Item not found.'], 404);
        }
    }
}
