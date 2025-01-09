<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductImage;

use App\Models\ProductsSystem\ProductSystem\ProductImage;

class IndexProductImage
{
    public function execute(array $filters, int $perPage = 20)
    {
        try {
            // Start a query builder
            $query = ProductImage::query();

            // Dynamically apply filters
            foreach ($filters as $key => $value) {
                if ($key === 'product_name') {
                    $query->where($key, 'LIKE', '%' . $value . '%');
                } elseif ($value !== null) {
                    $query->where($key, $value);
                }
            }

            // Apply pagination - perPage value is coming from the request
            //thus it is handling the number of return resource dynamicly
            $productsImage = $query->paginate($perPage);

            return $productsImage;
        } catch (\Illuminate\Database\QueryException $e) {
            throw new \RuntimeException('A database error occurred: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            throw new \RuntimeException('An unexpected error occurred: ' . $e->getMessage(), 500);
        }
    }
}
