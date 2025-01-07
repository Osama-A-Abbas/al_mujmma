<?php
// use App\Services\ProductsSystem\ProductSystem\Brand\ShowBrand;
namespace App\Services\ProductsSystem\ProductSystem\Brand;

use App\Models\ProductsSystem\ProductSystem\Brand;
use App\Http\Requests\ProductsSystem\ProductSystem\Brand\CreateBrandRequest;

class ShowBrand
{
    public function execute($brand_id)
    {
        try {
            $brand = Brand::findOrFail($brand_id);

            return response()->json([
                'success' => true,
                'data' => $brand,
            ],  200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Brand not found.'], 404);
        }
    }
}
