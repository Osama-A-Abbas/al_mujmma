<?php

namespace App\Services\ProductsSystem\SizeOption;

use App\Models\ProductsSystem\SizeOption;

class UpdateSizeOption
{
    public function execute($request, int $product_id)
    {
        try {
            // Find the product
            $product = SizeOption::findOrFail($product_id);

            // Update product attributes
            $product->update($request->validated());

            // Return the updated product
            return $product;
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Size Option not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
}
