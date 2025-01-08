<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductImage;

use App\Models\ProductsSystem\ProductSystem\Product;

class ShowProductImage
{

    public function execute(int $product_id)
    {
        try {
            $product = Product::findOrFail($product_id);

            return response()->json([
                'success' => true,
                'data' => $product,
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Product not found.'], 404);
        }
    }
}
