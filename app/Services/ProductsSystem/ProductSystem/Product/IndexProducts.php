<?php

namespace App\Services\ProductsSystem\ProductSystem\Product;

use App\Models\ProductsSystem\ProductSystem\Product;
use App\Http\Requests\ProductsSystem\ProductSystem\Product\FilterProductsRequest;

class IndexProducts
{
    public function execute($request)
    {
        try {
            // Start a query builder
            $query = Product::query();

            // Apply filters if they exist
            if ($request->has('product_name')) {
                $query->where('product_name', 'LIKE', '%' . $request->input('product_name') . '%');
            }

            if ($request->has('product_description')) {
                $query->where('product_description', 'LIKE', '%' . $request->input('product_description') . '%');
            }

            if ($request->has('care_instructions')) {
                $query->where('care_instructions', 'LIKE', '%' . $request->input('care_instructions') . '%');
            }

            if ($request->has('about')) {
                $query->where('about', 'LIKE', '%' . $request->input('about') . '%');
            }

            if ($request->has('global_category_id')) {
                $query->where('global_category_id', $request->input('global_category_id'));
            }

            if ($request->has('brand_id')) {
                $query->where('brand_id', $request->input('brand_id'));
            }

            // Execute query and paginate results
            $products = $query->paginate(20); // or any desired pagination count

            return $products;
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message' => 'A database error occurred: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }
}
