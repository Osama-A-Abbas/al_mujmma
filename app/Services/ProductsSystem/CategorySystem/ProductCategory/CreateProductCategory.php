<?php

namespace App\Services\ProductsSystem\CategorySystem\ProductCategory;

use App\Models\ProductsSystem\CategorySystem\ProductCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateProductCategory
{
    public function execute($request)
    {
        try {
            DB::beginTransaction();

            $productCategory = new ProductCategory;

            $productCategory->category_name = $request->category_name;
            $productCategory->category_description = $request->category_description;
            $productCategory->size_category_id = $request->size_category_id;
            $productCategory->parent_category_id = $request->parent_category_id;

            // Save the model first to get the ID
            $productCategory->save();

            // Handle image upload
            if ($request->hasFile('category_image')) {
                try {
                    $productCategory->category_image = $this->handleImageUpload($request->file('category_image'), $productCategory->id);
                    $productCategory->save(); // Save again to update the image field
                } catch (\Exception $e) {
                    Log::error('Image upload failed: ' . $e->getMessage());
                    return response()->json(['message' => 'Failed to upload image.'], 500);
                }
            }

            DB::commit();

            return $productCategory;
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

    private function handleImageUpload($image, $id)
    {
        // $path = 'products-system/categories/global-categories/' . $id;

        $path = 'products-system/product-categories/' . $id;
        $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

        return $image->storeAs($path, $fileName, 'public');
    }
}
