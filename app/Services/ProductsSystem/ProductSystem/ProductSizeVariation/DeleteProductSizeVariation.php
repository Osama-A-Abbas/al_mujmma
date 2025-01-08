<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductSizeVariation;

use App\Models\ProductsSystem\ProductSystem\ProductSizeVariation;
use Illuminate\Support\Facades\Auth;

class DeleteProductSizeVariation
{
    public function execute(int $product_size_variation_id)
    {
        try {
            // Find the product
            $productSizeVariation = ProductSizeVariation::findOrFail($product_size_variation_id);

            // Delete the product
            $productSizeVariation->delete();

            // Return a success message
            return response()->json([
                'message' => 'Product Size Variation deleted successfully.',
                'deleted_product_size_variation_info' => $productSizeVariation,
                'deleted_by' => Auth::user()->only(['id', 'name', 'email', 'user_type_id', 'status_id']),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Product Size Variation not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
