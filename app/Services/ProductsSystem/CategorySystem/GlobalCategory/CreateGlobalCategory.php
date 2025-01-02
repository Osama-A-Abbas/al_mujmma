<?php
namespace App\Services\ProductsSystem\CategorySystem\GlobalCategory;

use App\Models\ProductsSystem\CategorySystem\GlobalCategory;
use Illuminate\Support\Facades\Log;

class CreateGlobalCategory
{
    public function execute($request)
    {
        $globalCategory = new GlobalCategory;

        $globalCategory->name = $request->name;
        $globalCategory->description = $request->description;

        // Save the model first to get the ID
        $globalCategory->save();

        // Handle image upload
        if ($request->hasFile('image')) {
            try {
                $globalCategory->image = $this->handleImageUpload($request->file('image'), $globalCategory->id);
                $globalCategory->save(); // Save again to update the image field
            } catch (\Exception $e) {
                Log::error('Image upload failed: ' . $e->getMessage());
                return response()->json(['message' => 'Failed to upload image.'], 500);
            }
        }

        return $globalCategory;
    }

    private function handleImageUpload($image, $id)
    {
        // $path = 'products-system/categories/global-categories/' . $id;

        $path = 'global-categories/' . $id;
        $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

        return $image->storeAs($path, $fileName, 'public');
    }
}
