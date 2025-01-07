<?php

namespace App\Services\ProductsSystem\CategorySystem\SizeCategory;

use App\Models\ProductsSystem\CategorySystem\SizeCategory;


class UpdateSizeCategory
{
    public function execute($request, int $product_id)
    {
        try {
            // Find the product
            $product = SizeCategory::findOrFail($product_id);

            // Update product attributes
            $product->update($request->validated());

            // Return the updated product
            return $product;
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Size Category not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
