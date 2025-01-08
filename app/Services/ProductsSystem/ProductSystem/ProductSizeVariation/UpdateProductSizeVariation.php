<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductSizeVariation;

use App\Models\ProductsSystem\ProductSystem\ProductSizeVariation;

class UpdateProductSizeVariation
{

    public function execute($request, int $product_size_variation_id)
    {
        try {
            // Find the product
            $productSizeVariation = ProductSizeVariation::findOrFail($product_size_variation_id);

            // Update product attributes
            $productSizeVariation->update($request->validated());

            // Return the updated product
            return $productSizeVariation;
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Product Size Variation not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
