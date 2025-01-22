<?php

namespace App\Services\ProductsSystem\ProductSystem\ProductItem;

use App\Models\ProductsSystem\ProductSystem\ProductItem;
use Illuminate\Pagination\LengthAwarePaginator;


class IndexProductItem
{
    public function execute(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        try {
            // Start building the query
            $query = ProductItem::with(['product', 'product.productCategory', 'images', 'product.brand']); // Eager load necessary relationships

            // Apply filters explicitly
            if (isset($filters['original_price'])) {
                $query->where(function ($subQuery) use ($filters) {
                    $subQuery->where('original_price', $filters['original_price'])
                             ->orWhere('original_price', 'LIKE', $filters['original_price'] . '%');
                });
            }

            if (isset($filters['sale_price'])) {
                $query->where(function ($subQuery) use ($filters) {
                    $subQuery->where('sale_price', $filters['sale_price'])
                             ->orWhere('sale_price', 'LIKE', $filters['sale_price'] . '%');
                });
            }

            if (isset($filters['stock_quantity'])) {
                $query->where('stock_quantity', $filters['stock_quantity']);
            }

            if (isset($filters['market_id'])) {
                $query->where('market_id', $filters['market_id']);
            }

            if (isset($filters['product_id'])) {
                $query->where('product_id', $filters['product_id']);
            }

            if (isset($filters['product_name'])) {
                $query->whereHas('product', function ($subQuery) use ($filters) {
                    $subQuery->where('product_name', 'LIKE', '%' . $filters['product_name'] . '%');
                });
            }

            if (isset($filters['product_category_id'])) {
                $query->whereHas('product.productCategory', function ($subQuery) use ($filters) {
                    $subQuery->where('id', $filters['product_category_id']);
                });
            }

            if (isset($filters['brand_id'])) {
                $query->whereHas('product.brand', function ($subQuery) use ($filters) {
                    $subQuery->where('id', $filters['brand_id']);
                });
            }

            // Handle pagination with 'per_page'
            $perPage = $filters['per_page'] ?? $perPage;

            // Return paginated results
            return $query->paginate($perPage);
        } catch (\Exception $e) {
            // Handle errors gracefully
            throw new \RuntimeException('An error occurred while retrieving products.');
        }
    }
}
// class IndexProductItem
// {
//     public function execute(array $filters, int $perPage = 20): LengthAwarePaginator
//     {
//         try {
//             // Start building the query
//             $query = ProductItem::query();

//             // Apply filters explicitly
//             if (isset($filters['original_price'])) {
//                 $query->where(function ($subQuery) use ($filters) {
//                     $subQuery->where('original_price', $filters['original_price'])
//                              ->orWhere('original_price', 'LIKE', $filters['original_price'] . '%');
//                 });
//             }

//             if (isset($filters['sale_price'])) {
//                 $query->where(function ($subQuery) use ($filters) {
//                     $subQuery->where('sale_price', $filters['sale_price'])
//                              ->orWhere('sale_price', 'LIKE', $filters['sale_price'] . '%');
//                 });
//             }

//             if (isset($filters['stock_quantity'])) {
//                 $query->where('stock_quantity', $filters['stock_quantity']);
//             }

//             if (isset($filters['market_id'])) {
//                 $query->where('market_id', $filters['market_id']);
//             }

//             if (isset($filters['product_id'])) {
//                 $query->where('product_id', $filters['product_id']);
//             }

//             // Handle pagination with 'per_page'
//             $perPage = $filters['per_page'] ?? $perPage;

//             // Return paginated results
//             return $query->paginate($perPage);
//         } catch (\Exception $e) {
//             // Handle errors gracefully
//             throw new \RuntimeException('An error occurred while retrieving products.');
//         }
//     }
// }
