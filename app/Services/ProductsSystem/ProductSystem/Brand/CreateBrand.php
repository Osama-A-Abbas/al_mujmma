<?php
// use App\Services\ProductsSystem\ProductSystem\Brand\CreateBrand;
namespace App\Services\ProductsSystem\ProductSystem\Brand;

use App\Models\ProductsSystem\ProductSystem\Brand;
use Illuminate\Support\Facades\Log;

class CreateBrand
{
    public function execute($request)
    {
        $brand = new Brand();
        $brand->brand_name = $request->brand_name;
        $brand->brand_description = $request->brand_description;

        $brand->save();
        if ($request->hasFile('brand_logo')) {
            try {
                $brand->brand_logo = $this->handleImageUpload($request->file('brand_logo'), $brand->id);
                $brand->save(); // Save again to update the image field
            } catch (\Exception $e) {
                Log::error('Image upload failed: ' . $e->getMessage());
                return response()->json(['message' => 'Failed to upload image.'], 500);
            }
        }

        return $brand;
    }

    private function handleImageUpload($image, $id)
    {
        // $path = 'products-system/categories/global-categories/' . $id;

        $path = 'products-system/brands/' . $id;
        $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

        return $image->storeAs($path, $fileName, 'public');
    }

}
