<?php

namespace App\Services\ProductsSystem\SizeCategory;

use App\Models\ProductsSystem\SizeCategory;

class ShowSizeCategory
{
    public function execute($size_category_id)
    {
        try {
            $sizeCategory = SizeCategory::findOrFail($size_category_id);

            return response()->json([
                'success' => true,
                'data' => $sizeCategory,
            ],  200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Product Category not found.'], 404);
        }
    }
}
