<?php

namespace App\Services\ProductsSystem\ProductSystem\Product;

use App\Models\ProductsSystem\ProductSystem\Product;

class ShowProduct
{



    public function execute(int $product_id): array
    {
        try {
            // Fetch the product with related models
            $product = Product::with(['productCategory', 'brand'])->findOrFail($product_id);

            // Return structured response
            return [
                'success' => true,
                'data' => $product,
            ];
        } catch (\Exception $e) {
            // Throw a more descriptive error
            throw new \RuntimeException('Product not found.', 404);
        }
    }
    // public function execute(int $product_id)
    // {
    //     try {
    //         $product = Product::findOrFail($product_id);

    //         return response()->json([
    //             'success' => true,
    //             'data' => $product,
    //         ], 200);

    //     } catch (\Exception $e) {
    //         return response()->json(['message' => 'Product not found.'], 404);
    //     }
    // }
}
