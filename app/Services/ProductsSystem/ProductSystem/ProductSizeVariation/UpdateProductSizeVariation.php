<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductSizeVariation;

use App\Models\ProductsSystem\ProductSystem\Product;

class UpdateProductSizeVariation
{

    public function execute($request, int $product_id)
    {
        try {
            // Find the product
            $product = Product::findOrFail($product_id);

            // Update product attributes
            $product->update($request->validated());

            // Return the updated product
            return $product;
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Product not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
