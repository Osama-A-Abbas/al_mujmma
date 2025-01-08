<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductSizeVariation;

use App\Models\ProductsSystem\ProductSystem\Product;

class DeleteProductSizeVariation
{
    public function execute(int $product_id)
    {
        try {
            // Find the product
            $product = Product::findOrFail($product_id);

            // Delete the product
            $product->delete();

            // Return a success message
            return response()->json([
                'message' => 'Product deleted successfully.',
                'deleted_product_info' => $product
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Product not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
