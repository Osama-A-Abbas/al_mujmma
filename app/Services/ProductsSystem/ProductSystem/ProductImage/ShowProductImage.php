<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductImage;

use App\Models\ProductsSystem\ProductSystem\ProductImage;

class ShowProductImage
{

    public function execute(int $product_image_id)
    {
        try {
            $productImage = ProductImage::findOrFail($product_image_id);

            return response()->json([
                'success' => true,
                'data' => $productImage,
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Product Image not found.'], 404);
        }
    }
}
