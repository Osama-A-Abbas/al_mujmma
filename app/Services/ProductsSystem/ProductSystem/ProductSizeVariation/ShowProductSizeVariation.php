<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductSizeVariation;

use App\Models\ProductsSystem\ProductSystem\ProductSizeVariation;

class ShowProductSizeVariation
{

    public function execute(int $product_size_variation_id)
    {
        try {
            $productSizeVariation = ProductSizeVariation::findOrFail($product_size_variation_id);

            return response()->json([
                'success' => true,
                'data' => $productSizeVariation,
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Product Size Variation not found.'], 404);
        }
    }
}
