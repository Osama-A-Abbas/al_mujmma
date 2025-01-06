<?php
// use App\Services\ProductsSystem\ProductSystem\Brand\ShowBrand;
namespace App\Services\ProductsSystem\ProductSystem\Brand;

use App\Models\ProductsSystem\ProductSystem\Brand;
use App\Http\Requests\ProductsSystem\ProductSystem\Brand\CreateBrandRequest;

class ShowBrand
{
    public function execute($request)
    {
        try {
            $validatedId = request()->validate([
                'brand_id' => 'required|exists:brands,id'
            ]);

            return Brand::findOrFail($validatedId);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Brand not found.'], 404);
        }
    }
}
