<?php

namespace App\Services\ProductsSystem\CategorySystem\ProductCategory;

use App\Models\ProductsSystem\CategorySystem\ProductCategory;

class ShowProductCategory
{
    public function execute($product_category_id)
    {
        try {
            $productCategory = ProductCategory::findOrFail($product_category_id);

            return response()->json([
                'success' => true,
                'data' => $productCategory,
            ],  200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Product Category not found.'], 404);
        }
    }
}
